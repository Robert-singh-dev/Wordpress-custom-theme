const { src, dest, watch, series, parallel } = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');
const sourcemaps = require('gulp-sourcemaps');
const browserSync = require('browser-sync').create();

/* Paths */
const paths = {
  scss: 'src/scss/**/*.scss',
  js: 'src/js/**/*.js'
};

/* SCSS task */
function styles() {
  return src(paths.scss)
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(cleanCSS())
    .pipe(rename({ suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest('dist/css'))
    .pipe(browserSync.stream());
}

/* JS task */
function scripts() {
  return src(paths.js)
    .pipe(sourcemaps.init())
    .pipe(uglify())
    .pipe(rename({ suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest('dist/js'))
    .pipe(browserSync.stream());
}

/* BrowserSync */
function serve() {
  browserSync.init({
    proxy: 'http://localhost/etereo', // 🔁 change if needed
    notify: false
  });

  watch(paths.scss, styles);
  watch(paths.js, scripts);
  watch('**/*.php').on('change', browserSync.reload);
}

exports.default = series(
  parallel(styles, scripts),
  serve
);
