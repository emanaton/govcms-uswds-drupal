'use strict';

const { watch, dest, src, series } = require('gulp');
const sass = require('gulp-sass')(require('sass-embedded'));
const sourcemaps = require('gulp-sourcemaps');
var sassGlob = require('gulp-sass-glob');
const postcss = require('gulp-postcss');

function buildStyles() {
  return src('styles.scss', { cwd: './sass' })
    .pipe(sourcemaps.init())
    .pipe(sassGlob())
    .pipe(
      sass({
        includePaths: [],
        precision: 10,
      })
    )
    .pipe(
      postcss([
        require('postcss-assets')(),
        require('autoprefixer')({
          remove: false,
        }),
        require('css-mqpacker')({
          sort: true,
        }),
      ]),
    )
    .pipe(sourcemaps.write('.'))
    .pipe(dest('./css'));
}

function fileWatch() {
  watch(
    [
      './sass/**/*.scss',
      './images/**/*.svg',
    ],
    { usePolling: true, interval: 1500 },
    series(buildStyles),
  );
}

const uswdsBuildStyles = (exports.uswdsBuildStyles = buildStyles);
const uswdsExtendWatch = (exports.uswdsExtendWatch = fileWatch);
exports.build = buildStyles;
exports.default = series(uswdsBuildStyles, uswdsExtendWatch);
