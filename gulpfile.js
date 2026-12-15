'use strict';

/**
 * Minify the application assets into build/assets, keeping the sources untouched.
 *
 *   npm run minify     build/assets/{css,scripts,html,master,system}
 *   npm run clean      remove build/
 *
 * The Docker image copies build/assets over assets/ (see Dockerfile).
 * Bower libraries in assets/libraries are already minified and are not touched.
 */
const fs = require('fs');
const { src, dest, parallel, series } = require('gulp');
const cleanCSS = require('gulp-clean-css');
const terser = require('gulp-terser');
const htmlmin = require('gulp-html-minifier-terser');

const BUILD = './build/assets';

function clean(done) {
    fs.rmSync('./build', { recursive: true, force: true });
    done();
}

function css() {
    return src('./assets/css/**/*.css', { base: './assets' })
        .pipe(cleanCSS({ level: 1 }))
        .pipe(dest(BUILD));
}

function js() {
    return src('./assets/scripts/**/*.js', { base: './assets' })
        .pipe(terser({
            compress: {
                drop_console: true,
                drop_debugger: true,
            },
        }))
        .pipe(dest(BUILD));
}

function html() {
    return src([
        './assets/**/*.html',
        '!./assets/libraries/**',
    ], { base: './assets' })
        .pipe(htmlmin({
            collapseWhitespace: true,
            conservativeCollapse: true,
            removeComments: true,
            //keep PTE template comments: <!--{!x}--> loops and {!css(<!--<link ...>-->)} excluded assets
            ignoreCustomComments: [/^!/, /^\s*\{/, /^\s*</],
            //inline scripts can hold PTE tags such as {!url()}: leave them as written
            minifyJS: false,
            minifyCSS: false,
        }))
        .pipe(dest(BUILD));
}

exports.clean = clean;
exports.css = css;
exports.js = js;
exports.html = html;
exports.minify = series(clean, parallel(css, js, html));
exports.default = exports.minify;
