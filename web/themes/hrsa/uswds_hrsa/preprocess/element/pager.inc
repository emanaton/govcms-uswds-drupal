<?php

/**
 * Implements hook_preprocess_pager().
 */


function uswds_hrsa_preprocess_pager(&$variables) {
  $variables['uswds_path'] = base_path() . 'themes/hrsa/uswds_hrsa/lib/uswds';
}
