<?php
use Drupal\Core\Url;
use Drupal\node\NodeInterface;

/**
 * Implements hook_preprocess_field().
 */

function uswds_extend_preprocess_field(&$variables) {

  // Datetime field multilinguage formatting is not well supported in the
  // current version, so this code circumvents the UI issues by overwriting the
  // date field value for Date Last Reviewed using custom code to generate the
  // needed format.
  if (
    in_array($variables['field_name'], [
      'field_date_last_reviewed',
      'field_last_reviewed', // because BSC is different =o/
    ])
    && !empty($variables['element'][0]['#attributes']['datetime'])
    && !empty($variables['element'][0]['#text'])
  ) {
    switch ($variables['element']['#language']) {
      case 'es':
        $pattern = "LLLL 'de' YYYY";
        break;
    }

    if (!empty($pattern)) {
      $variables['items'][0]['content']['#text'] =
      datefmt_format(
        datefmt_create(
          $variables['element']['#language'],
          pattern: $pattern
        ),
        strtotime($variables['element'][0]['#attributes']['datetime'])
      );
    }
  }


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
