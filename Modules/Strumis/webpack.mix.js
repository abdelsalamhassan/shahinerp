const mix = require('laravel-mix');
require('laravel-mix-merge-manifest');

mix.setPublicPath('../../public').mergeManifest();

mix.js(__dirname + '/Resources/assets/js/app.js', 'js/strumis.js')
    .sass( __dirname + '/Resources/assets/sass/app.scss', 'css/strumis.css');

if (mix.inProduction()) {
    mix.version();
}