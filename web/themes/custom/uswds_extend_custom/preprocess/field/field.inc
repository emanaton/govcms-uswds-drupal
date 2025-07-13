<?php

use Drupal\Core\Url;
use Drupal\node\NodeInterface;

function uswds_extend_custom_preprocess_field(&$variables) {
  $field_name = $variables['field_name'] ?? '';
  if ($field_name !== 'field_display_image') {
    return;
  }

  $node = $variables['element']['#object'] ?? null;
  if (empty($node) || !($node instanceof NodeInterface)) {
    return;
  }

  /**
   * Extract download link from archive/zip field(field_archive), make it available in field
   * template to be used by the display image field(field_display_image)
   */
  if ($node->hasField('field_archive') && !$node->field_archive->isEmpty()) {
    $media = $node
      ->field_archive
      ?->first()
      ?->get('entity')
      ?->getTarget()
      ?->getValue();

    if (!empty($media)) {
      $variables['archive_download_link'] =  Url::fromRoute(
        'media_entity_download.download',
        ['media' => $media->id()],
        ['query' => ['attachment' => null]]
      );
    } else {
      $variables['archive_download_link'] = null;
    }
  }
}
