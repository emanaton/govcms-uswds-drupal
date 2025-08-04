<?php
/**
 * @file
 * Alterations for ALL forms.
 */

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Entity\EntityFormInterface;
use Drupal\Core\Render\Element;
use Drupal\webform\WebformSubmissionForm;

/**
 * Implements hook_theme_suggestions_HOOK_alter().
 */
function uswds_extend_theme_suggestions_form_alter(array &$suggestions, array $variables) {
  $form_id = $variables['element']['#form_id'];
  $suggestions[] = 'form__' . $form_id;
}

/**
 * Implements hook_form_FORM_ID_alter().
 *
 * Modifications to Search Form for Search.gov
 */
function uswds_extend_form_search_block_form_alter(&$form, &$form_state) {

  $weight = -100;

  if (theme_get_setting('uswds_search_key_utf8')) {
    $form['utf8'] = [
      '#type' => 'hidden',
      '#value' =>  htmlspecialchars('✓', ENT_HTML5, 'UTF-8'),
      '#weight' => $weight++,
    ];
  }

  if (
    !!($keys = theme_get_setting('uswds_search_keys'))
    && !!($keys = preg_split('/\r\n|\r|\n/', $keys))
  ) {
    foreach ($keys as $values) {
      if (
        !!($val = explode('|', $values))
        && 2 == count($val)
      ) {
        $form[$val[0]] = [
          '#type' => 'hidden',
          '#value' => $val[1],
          '#weight' => $weight++,
        ];
      }
    }
  }

  // Remove Drupal's default search keys and replace with Search.gov's query
  unset($form['keys']);
  $form['query'] = [
      '#type' => 'search',
      '#title' => 'Search',
      '#title_display' => 'invisible',
      '#size' => 15,
      '#default_value' => '',
      '#attributes' => ['title' => t('Enter the terms you wish to search for.')],
    ];

  // Send search query to Search.gov
  $form['#action'] = theme_get_setting('uswds_search_action') ?? "https://govcms.com";
}

/**
 * Implements hook_form_alter().
 */
function uswds_extend_form_alter(&$form, FormStateInterface $form_state, $form_id) {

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



  // For public-facing pages, limit the width of forms.
  if (!\Drupal::service('router.admin_context')->isAdminRoute()) {

    // Let's exempt entity forms though; they should really be full width.
    $form_object = $form_state->getFormObject();
    if ($form_object instanceof EntityFormInterface) {
      if (!$form_object instanceof WebformSubmissionForm) {
        $form['#attributes']['class'][] = 'uswds-form-full';
        $form['#attributes']['class'][] = 'uswds-form-entity';
        return;
      }
    }

    $form['#attributes']['class'][] = 'usa-form usa-form--large';
  }

   if (
    _uswds_extend_has_required_fields($form)
    && (
      !array_key_exists('#uswds_extend_suppress_required_fields_notice', $form)
      || !$form["#uswds_extend_suppress_required_fields_notice"]
    )
    ) {
    $form['_required_fields_notice'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => t('<p>Required fields are marked with an asterisk (<abbr title="required" class="usa-hint usa-hint--required">*</abbr>).</p>')
    ];
    //Find the Current url of the page/ form.
    $request = \Drupal::request();
    $url = $request->getUri();

    //Update the message if the page is identified to be an ES Page.
    if (str_contains($url, '/es/')) {
      $form['_required_fields_notice']['#markup']=t('<p>Los campos obligatorios están marcados con un asterisco (<abbr title="required" class="usa-hint usa-hint--required">*</abbr>).</p>');
    }
  }
}

function _uswds_extend_has_required_fields(&$element) {
  $found_required = FALSE;

  // some webform elements have subordinate elements hidden in a key, but their titles are controlled by keys on the
  // parent, and all this must be dealt with special.
  if (array_key_exists('#webform_composite_elements', $element)) {
    $found_required = (
      _uswds_extend_has_required_fields($element['#webform_composite_elements'])
      || $found_required
    );
    foreach (element::children($element['#webform_composite_elements']) as $e) {
      $_e = '#' . $e . '__title';
      $element[$_e] = $element['#webform_composite_elements'][$e]['#title'];
    }
  }

  foreach (Element::children($element) as $e) {
    if (
      (
        array_key_exists('#type', $element[$e])
        && array_key_exists('#required', $element[$e])
        && !!$element[$e]['#required']
      )
    ) {
      if (array_key_exists('#title', $element[$e])) {
        $element[$e]['#title'] = t(
          $element[$e]['#title']
          . '<abbr title="required" class="usa-hint usa-hint--required">*</abbr>'
        );
      }
      $found_required = TRUE;
    }
    $found_required = (
      _uswds_extend_has_required_fields($element[$e])
      || $found_required
    );
  }
  return $found_required;
}

/**
 * Implements hook_preprocess_input__date().
 */
function uswds_preprocess_input__date(&$variables) {
  $variables['attributes']['class'][] = 'usa-input';
}
