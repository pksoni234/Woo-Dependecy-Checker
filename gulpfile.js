const gulp = require('gulp');
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');
const concat = require('gulp-concat');

// Minify and rename CSS
function minifyCSS() {
    return gulp.src('assets/css/style.css')  // Source CSS file
        .pipe(cleanCSS())                     // Minify the CSS
        .pipe(rename({ suffix: '.min' }))     // Rename with .min
        .pipe(gulp.dest('assets/css/'));      // Save output in assets/css/
}

// Minify and rename JS
function minifyJS() {
    return gulp.src('assets/js/scripts.js')  // Source JS file
        .pipe(uglify())                      // Minify JS
        .pipe(rename({ suffix: '.min' }))    // Rename with .min
        .pipe(gulp.dest('assets/js/'));      // Save output in assets/js/
}

// Watch task to run automatically
function watchFiles() {
    gulp.watch('assets/css/*.css', minifyCSS);
    gulp.watch('assets/js/*.js', minifyJS);
}

// Default task
exports.default = gulp.series(minifyCSS, minifyJS);
exports.watch = watchFiles;
