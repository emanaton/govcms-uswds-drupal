<?php

/**
 * @file
 * Alterations for ALL forms.
 */

use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_alter().
 */
function uswds_extend_custom_form_alter(&$form, FormStateInterface $form_state, $form_id) {
  // Alter the blogs views exposed filters
  if ($form_id == 'views_exposed_form' && ($form['#id'] == 'views-exposed-form- blogs-blog-landing-page')) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Filter Posts By:') . '</h2>'
    ];
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-search_api_fulltext']['label'] ?: t('Keywords');
  }

  // Alter the FAQ views exposed filters
  if ($form_id == 'views_exposed_form' && preg_match("/^views-exposed-form-faqs/", $form['#id'])) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Search FAQs:') . '</h2>'
    ];
//    $form['categories']['#options']['All'] = $form['#info']['filter-field_categories_target_id']['label'] ?: t('Category');
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-combine']['label'] ?: t('Keywords');
  }

  // Alter the Press Release View exposed filters
  if ($form_id == 'views_exposed_form' && $form['#id'] == 'views-exposed-form-press-releases-pr-page') {
    $form['actions']['reset'] = [
      '#value' => 'Reset',
      '#type' => 'submit',
      '#weight' => 10,
      '#access' => true
    ];
  }

  // Alter the press releases views exposed filters
  if ('views_exposed_form' == $form_id && 'views-exposed-form-press-releases-pr-page' == $form['#id']) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Search Recent Press Releases:') . '</h2>'
    ];
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-combine']['label'] ?: t('Keywords');
  }
}

/**
 * Implements hook_preprocess_input__date().
 */
function uswds_preprocess_input__date(&$variables) {
  $variables['attributes']['class'][] = 'usa-input';
}
