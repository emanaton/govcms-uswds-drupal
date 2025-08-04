<?php

use Drupal\Core\Render\Element;

/**
 * Implements hook_preprocess_HOOK() for block templates.
 */
function uswds_extend_preprocess_block(&$variables) {
  switch ($variables['base_plugin_id']) {
    case 'system_branding_block':
      $variables['logo_url'] = theme_get_setting('logo_url');
      $variables['logo_alt_text'] = theme_get_setting('logo_alt_text');
      break;
  }

  /*
   * For uswds_extend_menu_block types, retrieve the actual region from the block
   * entity configuration and pass that to a uswds utility/help function that
   * marks menu items as being in a menu region, which is used to communicate to
   * a menu block's region to its preprocessor and template.
   */
  if (
    !empty($variables['base_plugin_id'])
    && $variables['base_plugin_id'] === 'uswds_extend_menu_block'
  ) {

    // Try to get region from block entity, and default back to 'sidebar_first'.
    $region = (
    (
      !empty($variables['elements'])
      && !empty($variables['elements']['#id'])
      && !!($block = \Drupal::entityTypeManager()->getStorage('block')->load($variables['elements']['#id']))
    )
      ? $block->getRegion()
      : 'sidebar_first'
    );

    _uswds_mark_menu_items($variables, $region);
  }

  // If this block has a paragraph child, and that paragraph child has a
  // uswds_extend_modal, and that modal has a style set to alert_red, then add a
  // class to support that styling in the block wrapper.
  if (!empty($variables['content']['field_row_content'])) {
    foreach (Element::children($variables['content']['field_row_content']) as $delta => $row) {
      $element = $variables['content']['field_row_content'][$row];
      if (
        array_key_exists('#paragraph', $element)
        && 'uswds_extend_modal' == $element['#paragraph']->getType()
        && 'alert_red' == $element['#paragraph']->field_button_link_style->getValue()[0]['value']
      ) {
        $variables['attributes']['class'][] = 'modal-alert-red';
      }
    }
  }
}
