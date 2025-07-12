# HRSA Featured Content Boxes paragraph type

This paragraph type provides a grid of featured content boxes and the option to highlight them with a simple blue, yellow, or gray background color.

## Installation

1. Update the uswds_hrsa_module module to the latest version.
2. Copy the .yml files from this directory into the site's config/sync.
3. Run the config import.
4. Attach the `HRSA Featured Content Boxes` (plural) -- NOT `HRSA Featured Content Box` (singular) paragraph to the various content types that need to support it.
5. Run the config export.
6. Ensure when importing the following media types no conflicts arise: Documents (hrsa_documents), Images (hrsa_images), Remote Videos (hrsa_remote_videos)
7. If an older version of this Paragraph is already on the target site, then add an update hook as follows to the hrsa_custom module for the site:

```php
use Drupal\Core\Database\Database;

/**
 * Fix values in field_hrsa_highlight_content.
 */
function hrsa_custom_update_80xx() {
  $connection = Database::getConnection();

  $num_updated = $connection->update('paragraph__field_hrsa_highlight_content')
    ->fields([
      'field_hrsa_highlight_content_value' => 'yellow_gradient'
    ])
    ->condition('field_hrsa_highlight_content_value', 'yellow-gradient')
    ->execute();

    $num_updated = $connection->update('paragraph__field_hrsa_highlight_content')
    ->fields([
      'field_hrsa_highlight_content_value' => 'dark_yellow_gradient'
    ])
    ->condition('field_hrsa_highlight_content_value', 'dark-yellow-gradient')
    ->execute();
}
```
