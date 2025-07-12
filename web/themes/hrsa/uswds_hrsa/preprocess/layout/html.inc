<?php

/**
 * Implements hook_preprocess_html().
 */

/**
 * Set the selected screen width as a class on the page's body tag.
 *
 * @param $variables
 *
 * @return void
 */
function uswds_hrsa_preprocess_html(&$variables) {
  $variables['attributes']['class'][] = 'hrsa-width-' . theme_get_setting('uwsds_hrsa_screen_width', 'uswds_hrsa') ?? '1024';

  // For the NMMHH Page term example, the CSS Body Class field value is
  // nmmhh-page, which is the class that is ultimately included in the
  // <body> DOM element.
  if (
    !!($term_obj = uswds_hrsa_has_hrsa_formatting_attributes())
    && $term_obj->hasField('field_css_body_class')
    && !!($body_class = $term_obj->get('field_css_body_class')->getValue())
    && !!($body_class = $body_class[0]['value'])
  ) {
    $variables['attributes']['class'][] = $body_class;
  }
}
