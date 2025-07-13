<?php

use Drupal\Core\Render\Element;

/**
 * Implements hook_preprocess_HOOK() for block templates.
 */
function uswds_hrsa_preprocess_block(&$variables) {
  switch ($variables['base_plugin_id']) {
    case 'system_branding_block':
      $variables['logo_url'] = theme_get_setting('logo_url');
      $variables['logo_alt_text'] = theme_get_setting('logo_alt_text');
      break;
  }

  // If this block has a paragraph child, and that paragraph child has a
  // hrsa_uswds_modal, and that modal has a style set to alert_red, then add a
  // class to support that styling in the block wrapper.
  if (!empty($variables['content']['field_hrsa_row_content'])) {
    foreach (Element::children($variables['content']['field_hrsa_row_content']) as $delta => $row) {
      $element = $variables['content']['field_hrsa_row_content'][$row];
      if (
        array_key_exists('#paragraph', $element)
        && 'hrsa_uswds_modal' == $element['#paragraph']->getType()
        && 'alert_red' == $element['#paragraph']->field_button_link_style->getValue()[0]['value']
      ) {
        $variables['attributes']['class'][] = 'modal-alert-red';
        echo '';
      }
    }
  }
}
