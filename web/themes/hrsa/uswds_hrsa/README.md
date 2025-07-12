# HRSA USWDS Subtheme

This theme is to be used as a subtheme of the
[USWDS Drupal theme](https://drupal.org/project/uswds).

Files in this theme (or the USWDS) should not be modified directly. Any
customizations for a specific site should be done in an addtional child theme.
Compilation of Sass should also be done in that child theme.

A starter child theme can be found here: https://github.com/forumone/hrsa-uswds-custom

**NOTE: If you upgrade this base theme, you MUST recompile the CSS in any child themes
so they pull in the new changes.**

## USWDS Dependency

The `lib/uswds` folder contains all the font, image, JavaScript and Sass/CSS files from
the [United States Wed Design System](https://designsystem.digital.gov/) distribution.

## Contributing

Please create pull requests against the 1.x-RC (release candidate) branch and
assign to Corey Lafferty (coreylafferty) for review.

## Upgrading To Repo Versions
When upgrading a site to a newer tag/version of this repo, check your current version as compared to the one your going to, and perform any upgrade steps on that site as prescribed here.

### 1.2.9

The common bits of functionality in the Book notes have been moved up the uswds_hrsa shared module. Please make the following adjustments to accommodate that.
1. If present, locate and remove:
    1.  the `uswds_hrsa_custom_preprocess_node__book` hook
    1. `web/themes/custom/uswds_hrsa_custom/sass/01-core/mixins/_exposed-filters.scss`
    1. `web/themes/custom/uswds_hrsa_custom/sass/03-components/book-nav/_book-nav.scss`
    1. `web/themes/custom/uswds_hrsa_custom/sass/03-components/file-print/_file-print.scss`
    1. `web/themes/custom/uswds_hrsa_custom/sass/03-components/view/_view--hrsa-book-printable-pdf.scss`
    1. `web/themes/custom/uswds_hrsa_custom/sass/03-components/view/_view--hrsa-book-search.scss`
    1. `web/themes/custom/uswds_hrsa_custom/templates/navigation/book-navigation.html.twig`
    1. `web/themes/custom/uswds_hrsa_custom/templates/node/node--book--full.html.twig`
    1. `web/themes/custom/uswds_hrsa_custom/templates/node/node--book--teaser.html.twig`
1. Check your codebase to see if `web/themes/custom/uswds_hrsa_custom/images/print.svg` is present, if so, if it's being used, and if not, then delete it
1. Replace the "Body" field on the book content type with the Meta Description field; See the Ryan White site for an example of this.
    1. Create the `field_hrsa_meta_description` if it doesn't exist already, and add it to the book node.
    1. Remove the `Body` field from the book node.
    1. If it's not already there, add `[node:field_hrsa_meta_description:value]` to the Metatag -> Content -> description field.
1. Copy all of the book-related permissions from the RW site.
1. Install/update the hrsa-search-api-book module and perform the update steps in that README.md file.

### 1.2.10
n/a

### 1.2.11
The HRSA USWDS Alert paragraph type has been updated to include various bits of functionality, and the site needs to be updated to acoomodate this.
1. Create the `hrsa_uswds_alert` paragraph type (see implementation on WWW).
1. Add the `Supplemental Content` field to the `hrsa_faqs_categories` taxonomy (or create the taxonomy if it doesn't exist; follow the implementation on WWW).
1. Reconfigure the `hrsa_faqs` view, if present (if not, then create it based on implementation on WWW, along with the associated entity queue).
    1. For each display, add a Relationship to the field_hrsa_categories taxonomy.
    1. In fields, add `Supplemental Content`:
        1. Check `Exclude from display`
        1. In `Multiple Field Settings`, leave checked `Display all values in the same row`, set `Display type` to `Simple Separator`, and make `Separator` an empty field.
    1. Reorder the new `Supplemental Content` field to be at the top of the list.
    1. Update the `Content: Categories [hidden]` field; in `Rewrite Results`:
        1. Select the `Override the output of this field with custom text` option.
        1. In the `Text` field that pops up, enter: `<h2>{{ field_hrsa_categories }}</h2>{{ field_supplemental_content }}`

### 1.2.12
USWDS Alert Option box template formatting has been added to the repo uswds_hrsa.  If the alert option is on a site, then perform following steps:
1. Remove the file: /web/themes/custom/uswds_hrsa_custom/templates/paragraphs/paragraph--hrsa-uswds-alert.html.twig
2. Remove the function uswds_hrsa_custom_preprocess_paragraph__hrsa_uswds_alert from the preprocessor: web/themes/custom/uswds_hrsa_custom/preprocess/paragraph/paragraph.preprocess.inc


### 1.2.18
Added setting to make the heros wide or not depending on need. When upgrading, add the boolean field_hrsa_wide_hero field to the hrsa_hero paragraph type. See the implementation on WWW for a working example.

### 1.2.19
n/a (various fixes to books functionality)

### 1.2.20
n/a (minor styling tweaks to paragraphs)

### 1.2.21
n/a (moving the responsive table and accordion logic up in to uswds_hrsa)

### 1.2.22
n/a (minor styling tweaks to sub/sup size)

### 1.2.23
n/a (minor styling tweaks to hero text coloring)

### 1.2.24
n/a (minor styling tweaks to header image formatting)

### 1.2.25
n/a (minor styling tweaks to header summary display)

### 1.2.26
n/a (adding support for Reference List views)
### 1.2.27..1.2.57
n/a

### 1.2.58
Update the search settings:
* Edit the file web/themes/custom/uswds_hrsa_custom/preprocess/form/form.inc.
  * Locate the uswds_hrsa_custom_form_search_block_form_alter() function.
  * Take note of the initialism in #value.
  * Delete the setting of $form['affiliate'] in the uswds_hrsa_custom_form_search_block_form_alter() (and delete the function if that's the only thing in there).
* Open /admin/appearance/settings/uswds_hrsa_custom (and any other subthemes on this site);
  * Set the new Search Keys field to a value of "affiliate|SITE" (where "SITE" is the initialism for this site taken from the )
  * click save
* Export config in order to capture the three new theme settings fields.

### 2.37
 Please remove any HRSA FAQ related code from the project repo that deals with generating the edit links.
1. If present, remove the edit-link and timestamp related code within the `uswds_hrsa_custom_preprocess_node__hrsa_faq` from `web/themes/custom/uswds_hrsa_custom/preprocess/node/node.inc`. This code is now lives within the uswds_hrsa module.
1. If present, delete `web/themes/custom/uswds_hrsa_custom/templates/views/views-view-unformatted--hrsa-faqs.html.twig`.
1. If present, delete `web/themes/custom/uswds_hrsa_custom/sass/03-components/links/_links.scss`.
1. If present, delete `web/themes/custom/uswds_hrsa_custom/templates/node/node--hrsa-faq--teaser.html.twig`.

### 2.40
Updates resource list views to accommodate multiple secondary search filter options. See implementation on WWW Events Calendar list page for a working example.

### 1.2.59
Introduces an option to choose between 1024 or 1400 px width, with 1024 px as the default setting.
To switch the screen width to 1400 px:
1. Navigate to `/admin/appearance/settings/uswds_hrsa`, and under Page element display, select the Screen Width to 1400.
1. Set the layout max-width of the containers for each USWDS variable in the `USWDS_HRSA_CUSTOM` theme to `widescreen` (see implementation on MCHB):
    1. Update `web/themes/custom/uswds_hrsa_custom/sass/00-uswds-variables/_uswds-theme-components.scss`
    1. Update `web/themes/custom/uswds_hrsa_custom/sass/00-uswds-variables/_uswds-theme-spacing.scss`
1. Update 1400 layout in the USWDS_HRSA_CUSTOM theme as necessary:
    1. Create `01-main-layout.scss` in `web/themes/custom/uswds_hrsa_custom/sass/03-components/01-main-layout/01-main-layout.scss`
    1. Wrap your custom scss inside `hrsa-width-1400` class selector (only for 1400 layout style).
    1. Search for `@include main-content-wide-bleed()` in all SCSS files and replace it with `@include hrsa-main-content-wide-bleed()`
    1. Copy the element/class/ID selector(s) that have `@include main-content-wide-bleed()` and paste them inside `01-main-layout.scss` file and replace `@include main-content-wide-bleed()` with `@include hrsa-main-content-wide-bleed($max-width-1400)`, ensure to enclose the change within `.main-content--no-sidebars .grid-container` class.
    1. See `web/themes/hrsa/uswds_hrsa/sass/03-components/01-main-layout/01-main-layout.scss` on MCHB for an example.
1. Run `lando build` and `lando drush cr`

To switch back the screen width to 1024 px:
1. Navigate to `/admin/appearance/settings/uswds_hrsa`, and under Page element display, select the Screen Width to 1024.
1. Comment out all `...max-width` tokens (such as `$theme-grid-container-max-width`, `$theme-banner-max-width`, `$theme-site-margins-breakpoint`...) in the following files.
    1. Update `web/themes/custom/uswds_hrsa_custom/sass/00-uswds-variables/_uswds-theme-components.scss`
    1. Update `web/themes/custom/uswds_hrsa_custom/sass/00-uswds-variables/_uswds-theme-spacing.scss`
1. Run `lando build` and `lando drush cr`

### 2.64
Updates theme to add gray background option to the featured content boxes paragraph type and makes minor sizing adjustments for placement on the front page.