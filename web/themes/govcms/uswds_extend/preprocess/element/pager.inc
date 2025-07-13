<?php

/**
 * Implements hook_preprocess_pager().
 */


function uswds_extend_preprocess_pager(&$variables) {
  $variables['uswds_path'] = base_path() . 'themes/govcms/uswds_extend/lib/uswds';
}
