## Changelog

### 1.5.2 (15 Dec 2026)
**Frontend libraries**
* Bower keeps only jQuery ^3.7.1 and Bootstrap ^4.6.2: fixes the jQuery version conflict and the dead git dependencies. To update an existing `assets/libraries`, run `npx bower prune && npx bower install`: prune first, or the old libraries block the jQuery upgrade.
* The master layout loads `bootstrap.bundle.min.js` (with Popper) and no longer loads the unused bootbox.

**Minify**
* `npm run minify` writes to `build/assets` instead of overwriting the sources in `assets`.
* PTE template comments such as `<!--{!x}-->` are kept, and `assets/libraries` is not minified again.
* gulp 5 with clean-css and terser, which also drops `console.*` and `debugger`; Babel is removed.
* Build tools are devDependencies, bower included; Node.js 18 or newer.

**Other**
* Docker builds the frontend on Node 22 and runs `bower install` itself.
* The readme lists PHP 8, `npm install` and `bower install`.

### 1.5.1 (15 Dec 2026)
**Fixes**
* Page titles no longer end with a stray full stop: `#Value title Welcome.` became `#Value title Welcome` on the home page.

**Code style**
* Fixed the StyleCI findings in `config`, `controller`, `plugins`, `index.php` and `routes.php`: aligned arrays, cast spacing, single quotes, `exit` instead of `die`, trailing commas and docblock layout.
* Doc tags such as `#Value` and `#Template` now sit under a one-line summary, so the docblock summary rule cannot change their values.
* Removed an unused `DateTime` import from `plugins/Utility.php`.
* `config/routes.php` is reformatted; `php puko routes` writes it back in its own style when routes change.

### 1.5.0 (15 Dec 2026)
**Breaking**
* PHP 7.x is no longer supported: PHP 8.0 up to 8.5 is required.
* Requires the PHP extensions `curl`, `json`, `openssl`, `pdo` and `session`.

**Dependencies**
* `puko/framework` ^1.5.1: Oracle and PostgreSQL improvements, transactions, SQL injection hardening, clearer error output, a complete `Sockets` middleware and `#Permission` any-of (`ADMIN|EDITOR`). See the framework changelog.
* `erusev/parsedown` ^1.8.0 and `vlucas/phpdotenv` ^5.6.1.
* `phpunit/phpunit` ^9.6.21, ^10.5, ^11.5 or ^12.5, chosen by the PHP version. Removed `cacheTokens` and `verbose` from `phpunit.xml`, which newer PHPUnit rejects.
* Suggests `ext-pdo_mysql` for MySQL databases and `ext-memcached` for the cache.

**Permission**
* New `config/permission.php` with the provider, auth class and data key for the short form `#Permission ADMIN`.
* New `plugins/auth/UserAuth` auth class. Login fails until `FindUser()` reads your users.

**Cache**
* Cache settings come from `.env`: `CACHE_ACTIVE`, `CACHE_HOST`, `CACHE_PORT`, `CACHE_EXPIRED` and `CACHE_KIND`.
* `CacheRequest` now turns on with `CACHE_ACTIVE=true`; before, the cache could never be activated.
* `CacheRequest` is skipped instead of failing when the memcached extension is not installed, reuses one connection per request, and `Set()` uses `CACHE_EXPIRED` when no lifetime is given.
* Fixed the memcached port in `.env.example` (11211).

**Docker**
* Alpine 3.22 with PHP 8.4.
* memcached now starts in the container and only listens on 127.0.0.1; port 11211 is no longer exposed.
