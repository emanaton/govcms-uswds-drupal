<?php

/**
 * Implements hook_preprocess_page().
 */

function uswds_extend_preprocess_page(&$variables) {
  // Set the path to the USWDS distribution.
  $variables['uswds_path'] = base_path() . 'themes/govcms/uswds_extend/lib/uswds';

  // Provide the footer settings
  $variables['uswds_extend_footer_sign_up'] = theme_get_setting('uswds_extend_footer_sign_up');
  $variables['uswds_extend_footer_sign_up_text'] = theme_get_setting('uswds_extend_footer_sign_up_text');
  $variables['uswds_extend_footer_sign_up_button_text'] = theme_get_setting('uswds_extend_footer_sign_up_button_text');
  $variables['uswds_extend_footer_sign_up_button_url'] = theme_get_setting('uswds_extend_footer_sign_up_button_url');
  $variables['uswds_extend_footer_widget'] = theme_get_setting('uswds_extend_footer_widget');
  $variables['uswds_extend_footer_widget_text'] = theme_get_setting('uswds_extend_footer_widget_text');
  $variables['uswds_extend_footer_widget_button_text'] = theme_get_setting('uswds_extend_footer_widget_button_text');
  $variables['uswds_extend_footer_widget_button_url'] = theme_get_setting('uswds_extend_footer_widget_button_url');
  $variables['uswds_extend_footer_widget_button_big_padding'] = theme_get_setting('uswds_extend_footer_widget_button_big_padding');
  $variables['uswds_extend_footer_social'] = theme_get_setting('uswds_extend_footer_social');
  $variables['uswds_extend_footer_social_facebook'] = theme_get_setting('uswds_extend_footer_social_facebook');
  $variables['uswds_extend_footer_social_twitter'] = theme_get_setting('uswds_extend_footer_social_twitter');
  $variables['uswds_extend_footer_social_youtube'] = theme_get_setting('uswds_extend_footer_social_youtube');
  $variables['uswds_extend_footer_social_linkedin'] = theme_get_setting('uswds_extend_footer_social_linkedin');
  $variables['uswds_extend_footer_social_instagram'] = theme_get_setting('uswds_extend_footer_social_instagram');
  $variables['uswds_extend_footer_contact'] = theme_get_setting('uswds_extend_footer_contact');
  $variables['uswds_extend_footer_contact_info'] = [
    '#markup' => theme_get_setting('uswds_extend_footer_contact_info')['value'],
  ];

  // The $variables['government_banner'] markup is usually added by
  // web/themes/contrib/uswds/preprocess/layout/page.preprocess.inc in response
  // to the `uswds_government_banner` theme setting checkbox being checked.
  // However, we also want this banner to show up on pages that have the
  // `field_uswds_extra_format_attr` field with a term selected that has
  // the `field_uswds_government_banner` checkbox set, so this code is doing the
  // same thing as is being done in the uswds base theme, but triggered on the
  // checkbox on that taxonomy.
  if (
    empty($variables['government_banner'])
    && !!($term_obj = uswds_extend_has_uswds_extra_format_attr())
    && $term_obj->hasField('field_uswds_government_banner')
    && !!($enable_banner = $term_obj->get('field_uswds_government_banner')->getValue())
    && !!$enable_banner[0]['value']
  ) {
    $variables['government_banner'] = [
      '#theme' => 'government_banner',
      '#image_base' => $variables['uswds_path'] . '/img',
    ];
  }
}

/* Adding theme suggestion for 40x pages to resolve 404 appearing in search. */
function uswds_extend_theme_suggestions_page_alter(array &$suggestions, array $variables){
  $http_error_suggestions = [
    'system.401' => 'page__401',
    'system.403' => 'page__403',
    'system.404' => 'page__404',
  ];
  $route_name = \Drupal::routeMatch()->getRouteName();
  if (isset($http_error_suggestions[$route_name])) {
    $suggestions[] = $http_error_suggestions[$route_name];
  }
  // Add content type theme suggestions
  if ($node = \Drupal::routeMatch()->getParameter('node')) {
    $suggestions[] = 'page__' . $node->bundle();
  }
  return $suggestions;
}

function uswds_extend_theme_suggestions_taxonomy_term_alter(array &$suggestions, array $variables) {
  /** @var \Drupal\taxonomy\TermInterface $term */
  $term = $variables['elements']['#taxonomy_term'];
  $sanitized_view_mode = strtr($variables['elements']['#view_mode'], '.', '_');
  // Add view mode theme suggestions.
  $suggestions[] = 'taxonomy_term__' . $sanitized_view_mode;
  $suggestions[] = 'taxonomy_term__' . $term->bundle() . '__' . $sanitized_view_mode;
  $suggestions[] = 'taxonomy_term__' . $term->id() . '__' . $sanitized_view_mode;
}
