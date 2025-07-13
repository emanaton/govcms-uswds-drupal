<?php

/**
 * @file
 * Importing theme functions.
 */

function uswds_extend_preprocess_media_oembed_iframe(&$variables) {
  if(strpos((string) $variables['media'], 'youtube.com') !== FALSE) {
    $variables['media'] = str_replace('www.youtube.com/', 'www.youtube-nocookie.com/', $variables['media']);
  }
}

/**
 * Implementation of hook_theme_suggestions_form_element_alter().
 */
function uswds_extend_theme_suggestions_details_alter(array &$suggestions, array $variables, $hook) {
  if (!empty($variables['element']['#id'])) {
    $suggestions[] =
      $hook
      . '__'
      . str_replace(
        '-',
        '_',
        $variables['element']['#id']
      );
  }
  if (!empty($variables['element']['#twig suggestion'])) {
    foreach ($variables['element']['#twig suggestion'] as $s) {
      $suggestions[] =str_replace('-', '_', $s);
    }
  }
}

/**
 * Implementation of hook_theme_suggestions_form_element_alter().
 */
function uswds_extend_theme_suggestions_form_element_alter(array &$suggestions, array $variables, $hook) {
  if (!empty($variables['element']['#id'])) {
    $suggestions[] =
      $hook
      . '__'
      . str_replace(
        '-',
        '_',
        $variables['element']['#id']
      );
  }
}

/**
 * Implementation of hook_theme_suggestions_menu_alter().
 */
function uswds_extend_theme_suggestions_menu_alter(array &$suggestions, array &$variables, $hook) {
  if ('books-menu' == $variables['menu_name']) {
    // Normally, the uswds theme's alter hooks run after uswds_extend. By running
    // it first, it adds its suggestions, and then won't do so again.
    uswds_theme_suggestions_menu_alter($suggestions, $variables);
    $suggestions[] = 'menu__sidebar_first__books_menu';
  }
  echo '';
  return $suggestions;
}

/**
 * Implementation of hook_theme_suggestions_form_element_label_alter().
 */
function uswds_extend_theme_suggestions_form_element_label_alter(array &$suggestions, array $variables, $hook) {
  if (!empty($variables['element']['#id'])) {
    $suggestions[] =
      $hook
      . '__'
      . str_replace('-', '_', $variables['element']['#id']);
  }
}
