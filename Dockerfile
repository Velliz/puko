# First-stage frontend minify.
FROM node:22-alpine AS minify

# bower fetches packages with git.
RUN apk --no-cache add git

# Create app directory.
RUN mkdir -p /var/www/html
WORKDIR /var/www/html
COPY . /var/www/html/

# node install.
RUN npm install --quiet

# frontend libraries into assets/libraries.
RUN npx bower install --allow-root --config.interactive=false

# minify into build/assets, then replace the sources with the minified files.
RUN npm run minify && cp -a build/assets/. assets/ && rm -rf build

# Second-stage PHP buid container.
FROM alpine:3.22

# memcached configurations.
ENV MEMCACHED_MEMORY 128
ENV MEMCACHED_MAX_CONNECTIONS 1024
ENV MEMCACHED_MAX_ITEM_SIZE 4M

# install packages.
RUN apk --no-cache add php84 php84-common php84-fpm php84-openssl php84-mbstring php84-curl \
    php84-zlib php84-xml php84-phar php84-intl php84-dom php84-xmlreader php84-ctype php84-pecl-memcached \
    php84-pdo php84-pdo_mysql php84-session php84-tokenizer \
    nginx supervisor curl git memcached musl zlib \
    && ln -sf /usr/bin/php84 /usr/bin/php

# configure nginx.
COPY bootstrap/nginx.conf /etc/nginx/nginx.conf

# Configure PHP-FPM.
COPY bootstrap/fpm-pool.conf /etc/php84/php-fpm.d/zzz_custom.conf
COPY bootstrap/php.ini /etc/php84/conf.d/zzz_custom.ini

# Configure supervisord.
COPY bootstrap/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Add application.
RUN mkdir -p /var/www/html
WORKDIR /var/www/html

# retreive from first-stage build.
COPY --from=minify /var/www/html/ /var/www/html/

# Install Composer.
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer
RUN composer install --no-dev --ignore-platform-reqs

# memcached listens on 127.0.0.1 only (see bootstrap/supervisord.conf): it has no authentication.

# Expose nginx.
EXPOSE 80 443

# run command from supervisord.
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
