const mix = require('laravel-mix');

mix.js('Resources/assets/js/app.js', 'js')
   .sass('Resources/assets/sass/app.scss', 'css');
