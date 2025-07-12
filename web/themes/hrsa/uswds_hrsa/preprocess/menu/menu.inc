<?php

/**
 * Implements hook_preprocess_HOOK() for block templates.
 *
 * @see uswds_hrsa_module_form_alter()
 */
function uswds_hrsa_preprocess_menu(&$variables) {
  // Check to see if this block has been set to use collapsable menus, setting
  // a boolean for use in twig.
  $collapsable_menus = uswds_hrsa_module_get_config_key('collapsable_menus', []);
  $variables['is_collapsable_menu'] = (
    !empty($variables['menu_block_configuration']['parent'])
    && ($id = md5($variables['menu_block_configuration']['parent']))
    && array_key_exists($id, $collapsable_menus)
    && !!$collapsable_menus[$id]
  );
}