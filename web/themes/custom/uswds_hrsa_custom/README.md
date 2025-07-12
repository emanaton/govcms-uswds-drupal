# USWDS HRSA Customization subtheme

The purpose of this subtheme is for site specific customizations (e.g., templates,
Sass, images, JS, etc.) to override or add to the
[uswds_hrsa parent theme](https://github.com/forumone/hrsa-uswds).
No code should ever be changed in the parent theme, as those changes would be
overridden when the theme is updated.

See the README.md file in the parent uswds_hrsa theme for more details.


### preprocess/form.inc

Be sure to update the affiliate value in this preprocess file to match
your site id.


### Compiling Sass

The following packages need to be installed on your system in order to compile the CSS
for this theme. However, as stated above, no files in this theme should be modified so compiling the Sass should not be necessary.  Sass

- [npm](https://www.npmjs.com/get-npm)
- [gulp](https://gulpjs.com/docs/en/getting-started/quick-start)
- [nvm](https://nvm.sh) *(optional)*

*To use nvm to use the proper npm version, after installing nvm:*
- *When beginning work on a project, navigate to theme root and run `nvm use`. nvm should install and/or use the specified node version for the theme.*
- *Note that you will need to install the gulp cli globally on any new version of node installed via npm, `npm install -g gulp-cli`*

This theme includes Gulp tasks to compile the CSS and watch for changes. To use these tasks,
first run the following NPM command in the theme folder.

```
npm install
```

To initiate the Gulp build tasks that compile the Sass and watch for changes, run the
following command in the theme directory:

```
gulp
```

To initiate the Gulp build task only (without watching for changes), run the following command
in the theme directory:

```
gulp build
```

