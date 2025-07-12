<?php

/**
 * @file
 * Alterations for ALL forms.
 */

use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_alter().
 */
function uswds_hrsa_custom_form_alter(&$form, FormStateInterface $form_state, $form_id) {
  // Alter the blogs views exposed filters
  if ($form_id == 'views_exposed_form' && ($form['#id'] == 'views-exposed-form-hrsa-blogs-hrsa-blog-landing-page')) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Filter Posts By:') . '</h2>'
    ];
    // $form['categories']['#options']['All'] = $form['#info']['filter-field_hrsa_categories']['label'];
    // $form['journal']['#options']['All'] = $form['#info']['filter-field_hrsa_journal_title']['label'];
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-search_api_fulltext']['label'] ?: t('Keywords');
  }

  // Alter the FAQ views exposed filters
  if ($form_id == 'views_exposed_form' && preg_match("/^views-exposed-form-hrsa-faqs/", $form['#id'])) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Search FAQs:') . '</h2>'
    ];
    $form['categories']['#options']['All'] = $form['#info']['filter-field_hrsa_categories_target_id']['label'] ?: t('Category');
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-combine']['label'] ?: t('Keywords');
  }

  // Alter the Press Release View exposed filters
  if ($form_id == 'views_exposed_form' && $form['#id'] == 'views-exposed-form-hrsa-press-releases-hrsa-pr-page') {
    $form['actions']['reset'] = [
      '#value' => 'Reset',
      '#type' => 'submit',
      '#weight' => 10,
      '#access' => true
    ];
  }

  // Alter the FO views exposed filters
  if ('views_exposed_form' == $form_id && 'views-exposed-form-funding-opportunities-page-1' == $form['#id']) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Filter Grant Funding Opportunities:') . '</h2>'
    ];
    $form['status']['#options']['All'] = array_key_exists('filter-field_fo_opportunity_status_field', $form['#info']) ? $form['#info']['filter-field_fo_opportunity_status_field']['label'] : t('Status');
    $form['bureau']['#options']['All'] = array_key_exists('filter-field_fo_bureau_target_id', $form['#info']) ? $form['#info']['filter-field_fo_bureau_target_id']['label'] : t('Bureau');
    //$form['search']['#attributes']['placeholder'] = array_key_exists('filter-combine', $form['#info']) ? $form['#info']['filter-combine']['label'] : t('TST--Keywords');
  }

  // Alter the press releases views exposed filters
  if ('views_exposed_form' == $form_id && 'views-exposed-form-hrsa-press-releases-hrsa-pr-page' == $form['#id']) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Search Recent Press Releases:') . '</h2>'
    ];
    $form['keyword']['#attributes']['placeholder'] = $form['#info']['filter-combine']['label'] ?: t('Keywords');
  }

  // Alter the FO views exposed filters
  if ('views_exposed_form' == $form_id && 'views-exposed-form-hrsa-calendar-page-1' == $form['#id']) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t('Filter Events By:') . '</h2>'
    ];
    $form['type']['#options']['All'] = t('Type');
    $form['start']['#attributes']['placeholder'] = t('Date');
    $form['keyword']['#attributes']['placeholder'] = t('ABC...Keywords');
  }
}

/**
 * Implements hook_preprocess_input__date().
 */
function uswds_preprocess_input__date(&$variables) {
  $variables['attributes']['class'][] = 'usa-input';
}
