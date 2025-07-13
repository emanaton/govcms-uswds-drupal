<?php

/**
 * Implements hook_preprocess_block().
 *
 * For uswds_extend_menu_block types, retrieve the actual region from the block
 * entity configuration and pass that to a uswds utility/help function that
 * marks menu items as being in a menu region, which is used to communicate to
 * a menu block's region to its preprocessor and template.
 *
 * @param array $variables
 *   An associative array of variables to pass to the theme template.
 *
 * @throws \Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException
 *    Thrown if the "block" entity type doesn't exist.
 * @throws \Drupal\Component\Plugin\Exception\PluginNotFoundException
 *    Thrown if the entity type storage handler couldn't be loaded.
 *
 * @see _uswds_mark_menu_items()
 */
function uswds_extend_custom_preprocess_block(&$variables) {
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
}
