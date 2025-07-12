# HRSA Callout Buttons paragraph type

This is a paragraph that displays icon(s) with a link. The uswds_hrsa theme has various supporting files for this, include twig, css, and svg images.

## Installation
1. install the SVG image field module
   1. composer require 'drupal/svg_image_field:^2.3'
   2. drush en -y svg_image_field_media_bundle
   3. drush cex -y
2. Copy the .yml files from this directory into the site's config/sync.
3. Run the config import.
4. Attach the `HRSA Callout Buttons` paragraph to the various content types that need to support it (although in this case this paragraph will most likely be included in the config of the HRSA hero paragraph type).
5. Run the config export.
