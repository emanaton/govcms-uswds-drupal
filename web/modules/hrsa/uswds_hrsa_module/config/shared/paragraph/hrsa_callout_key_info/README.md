# HRSA Callout Key Info paragraph type

This is a paragraph that displays an icon next to a block of text. The `uswds_hrsa` module has various supporting files for this, include twig, css, and svg images.

## Notes
* The `HRSA Horizontal Rule` paragraph type is also included here, as it's useful for layout out `HRSA Callout Key Info` paragraphs. See the example implementation on hrsagov for where best to enable this.

## Installation
1. Install Prerequisites.
   * SVG image field module.
      ```bash
      composer require 'drupal/svg_image_field:^2.3'
      ```
      ```bash
      drush en -y svg_image_field_media_bundle
      ```
      ```bash
      drush cex -y
      ```

2. Install the latest version of `uswds_hrsa`.
   ```bash
   composer require 'hrsa/uswds_hrsa:^3'
   ```

3. Install the latest version of `uswds_hrsa_module`.
   ```bash
   composer require 'hrsa/uswds_hrsa_module:^2'
   ```

4. Copy the YML files from this directory into the site's `config/sync` directory.
   ```bash
   cp ./web/modules/hrsa/uswds_hrsa_module/config/shared/paragraph/hrsa_callout_key_info/*.yml ./config/sync
   ```

5. Implement a `MODULE_update_N()` hook in `web/modules/custom/hrsa_custom/hrsa_custom.install` that calls `populateCalloutIconsTaxonomy()` (defined in `uswds_hrsa_module.module`).
   ```php
   /**
    * Populate the Callout Icons taxonomy.
   */
   function hrsa_custom_update_N() {
      uswds_hrsa_module_populate_callout_icons_taxonomy();
   }
   ```

6. Update Database.
   ```bash
   drush updb -y
   ```

7. Import config.
   ```bash
   drush cim -y
   ```

8. In the admin panel, attach the `HRSA Callout Key Info` paragraph to any content types that need to support it. (NOTE: If an older version of this module is already installed on the site, this has probably already been done.)

9. Export config.
   ```bash
   drush cex -y
   ```

10. For the Full HTML ck5 editor settings,
   * Ensure that the allowed tags include `<div class id>`.
   * Ensure that styles include `HRSA Horizontal Rule` set to `<div class="hrsa-hr">`.
