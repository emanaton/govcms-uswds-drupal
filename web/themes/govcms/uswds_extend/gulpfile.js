'use strict';

const { watch, dest, src, series} = require('gulp');
const Fiber = require('fibers');
const sass = require('gulp-sass');
const sourcemaps = require('gulp-sourcemaps');
const sassGlobImporter = require('node-sass-glob-importer');
const postcss = require('gulp-postcss');

function buildStyles() {
  return src('*.scss', { cwd: './sass' })
    .pipe(sourcemaps.init())
    .pipe(
      sass({
        includePaths: [],
        precision: 10,
        importer: sassGlobImporter(),
        fiber: Fiber,
      })
    )
    .pipe(
      sass({
        includePaths: ['./node_modules/breakpoint-sass/stylesheets'],
        precision: 10,
      }),
    )
    .pipe(
      postcss([
        require('postcss-assets')(),
        require('autoprefixer')({
          remove: false,
        }),
        require('css-mqpacker')({
          sort: true ,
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
