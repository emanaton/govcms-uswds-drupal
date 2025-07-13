<?php

use Drupal\Core\Render\Element;
use Drupal\views\ViewExecutable;

/**
 * Implements hook_form_ID_alter()
 * Implements hook_form_views_exposed_form_alter()
 *
 * Modify forms set as "resource list" views.
 *
 * @param $form
 * @param \Drupal\Core\Form\FormStateInterface $form_state
 * @param $form_id
 *
 * @return void
 */
function uswds_extend_form_views_exposed_form_alter(&$form, \Drupal\Core\Form\FormStateInterface $form_state, $form_id) {

  // only operate on "resource list" views.
  if (
    $form_id != 'views_exposed_form'
    || !($view = $form_state->get('view'))
    || !uswds_extra_is_resource_list_view($view, $view_options)
  ) {
    return;
  }

  // This suggestion is applied in uswds_extend_theme_suggestions_details_alter
  $form['secondary']['#twig suggestion'] = [
    'details--uswds-extend-resource-list',
  ];

  // add class to form wrapper
  $css_classes = [];
  $css_classes[] = $view->display_handler->getOption('css_class');
  $css_classes[] = 'uswds-extend-resource-list';
  $view->display_handler->setOption('css_class', implode(' ', array_filter($css_classes)));

  // if a custom title is set for this filter set, then add it
  if (!empty($view_options['reference_list_exposed_title'])) {
    $form['exposed_form_title'] = [
      '#weight' => -1000,
      '#type' => 'markup',
      '#markup' => '<h2>' . t($view_options['reference_list_exposed_title']) . '</h2>'
    ];
  }

  $form['#attached']['drupalSettings']['uswds_extend']['resource_view'] = $view_options;

  // if an "advanced filter" has been set with Better Exposed Filters, then
  // move it to the bottom of the form array.
  if (!empty($form['secondary'])) {
    $form['secondary']['#weight'] = 1000;
  }

  // count up the number of fields in the secondary fieldset and apply a class
  // to cause them to lay out appropriately.
  $secondary_count = 0;
  $combine_checkboxes = [];
  $combine_checkboxes_enable = uswds_extra_is_combine_checkbox_view($view, $view_options_combine);
  foreach (Element::children($form) as $key) {
    if (
      !empty($form[$key]['#group'])
      && 'secondary' == $form[$key]['#group']
    ) {
      if (
        $combine_checkboxes_enable
        && 'checkbox' == $form[$key]['#type']
      ) {
        $combine_checkboxes[$key] = $form[$key];

        // This will be rendered in a fieldset which itself has the "secondary"
        // group set on it, so remove this from the group so that it doesn't
        // render outside that fieldset.
        unset($combine_checkboxes[$key]['#group']);

        // Remove this element from the form because we're rendering it in our
        // own fieldset separately.
        unset($form[$key]);
      }
      else {
        $secondary_count++;
      }
    }
  }

  if (!!$combine_checkboxes) {
    // increment the group count for this fieldset of checkboxes.
    $secondary_count++;

    // Set a function to assume the default ("All") value when the checkbox is
    // unchecked.
    array_unshift($form['#submit'], 'uswds_extend_fix_bef_checkbox_filters');
    $form['#uswds_extend']['checkboxes'] = array_keys($combine_checkboxes);

    // set the collection of checkboxes as belonging to the secondary group
    // inside a fieldset element.
    $combine_checkboxes['#group'] = 'secondary';
    $combine_checkboxes['#type'] = 'fieldset';
    $combine_checkboxes['#attributes']['class'][] = 'fieldgroup';

    // set the fieldset's title to the value set in the Settings for this
    $combine_checkboxes['#title'] = $view_options_combine['combine_checkbox_filter_label'];

    $form['combine_checkboxes'] = $combine_checkboxes;
  }

  // If the number of columns is divisible by three, or if it's not divisible
  // by two, then use a three column layout; otherwise use a 2 column layout.
  if ($secondary_count > 2) {
    if (
      0 == $secondary_count % 3
      || 0 != $secondary_count % 2
    ) {
      $secondary_count = 3;
    }
    else {
      $secondary_count = 2;
    }
  }
  $form['secondary']['#attributes']['class'][] = 'bef--secondary-' . $secondary_count . '-col';

  // if Better Exposed Filters has been set to show the sort as a combined
  // field, then move that to the very very bottom where css styling will then
  // move it into the desired position; placing it at the bottom preserves the
  // correct tab order.
  if (!empty($form['sort'])) {
    $form['sort']['#weight'] = 1100;
  }

  array_unshift($form['#submit'], 'uswds_extend_fix_bef_filters');
}

/**
 * Implements hook_preprocess_views_view().
 *
 * Adjust view per Display Extender settings.
 *
 * @param $variables
 *
 * @return void
 */
function uswds_extend_preprocess_views_view(&$variables) {
  // only operate on "resource list" views.
  if (
    !($view = $variables['view'])
    || !uswds_extra_is_resource_list_view($view, $view_options)
  ) {
    return;
  }

  // if the anchor tag is set, then add the variable for the views.view template
  // to use to set the target anchor.
  if (
    !!($extenders = $view->getDisplay()->getExtenders())
    && !empty($extenders['uswds_extra_display_extender']->options['anchor_tag'])
    && !!($anchor_options = $extenders['uswds_extra_display_extender']->options['anchor_tag'])
    && $anchor_options['anchor_tag']
  ) {
    $variables['anchor_tag_text'] = (
      empty($anchor_options['anchor_tag_text'])
        ? $view->id()
        : $anchor_options['anchor_tag_text']
    );
  }

  // Set the classes needed by javascript to target the containers that need
  // "show more" links.
  $row_container_classes = [];
  switch($view_options['reference_list_show_more']){
    case 'limit':
      $row_container_classes[] = 'uswds-extend-resource-list-limit';
      break;
    case 'more':
      $row_container_classes[] = 'uswds-extend-resource-list-more';
      break;
  }
  $variables['row_container_classes'] = $row_container_classes;
}

/**
 * Set the default sort from the BEF filter in the $form_state.
 *
 * This is being done so that the view's pagination URLs have a default value
 * set. Without this, click on pagination before executing a sort results in
 * an error message being displayed: "An illegal choice has been detected.
 * Please contact the site administrator."
 *
 * @param $form
 * @param \Drupal\Core\Form\FormStateInterface $form_state
 *
 * @return void
 */
function uswds_extend_fix_bef_filters(&$form, \Drupal\Core\Form\FormStateInterface $form_state) {
  if (
    // check that the better exposed filter combined sort option has been set...
    !empty($form['#info']['sort-sort_bef_combine']['value'])
    // ... and get whatever key it's configured under for ease of reference...
    && ($combined_sort_key = $form['#info']['sort-sort_bef_combine']['value'])
    // ... and the user hasn't explicitly set the sort order yet...
    && !$form_state->getValue($combined_sort_key)
    // ... and check if the sort options are exposed to the user...
    && !empty($form[$combined_sort_key]['#options'])
    // ... and that there's a usable key set as the first sort option.
    && !!($sort_value = array_key_first($form[$combined_sort_key]['#options']))
  ) {
    $form_state->setValue($combined_sort_key, $sort_value);
  }
}

/**
 * Set the default values for BEF controlled checkboxes in the $form_state.
 *
 * @param $form
 * @param \Drupal\Core\Form\FormStateInterface $form_state
 *
 * @return void
 */
function uswds_extend_fix_bef_checkbox_filters(&$form, \Drupal\Core\Form\FormStateInterface $form_state) {
  if (!empty($form['#uswds_extend']['checkboxes'])) {
    $values = $form_state->getValues();
    foreach ($form['#uswds_extend']['checkboxes'] as $key) {
      if (
        !array_key_exists($key, $values)
        || !$values[$key]
      ) {
        $form_state->setValue($key, 'All');
      }
    }
  }
}

/**
 * Implements hook_views_pre_render()
 *
 * Move the "results" block (with the "record N of N of NNN" verbiage) out of
 * the header and into the space between the exposed filters and the query
 * results.
 *
 * @param ViewExecutable $view
 *
 * @return void
 */
function uswds_extend_views_pre_render(ViewExecutable $view) {
  if (uswds_extra_is_resource_list_view($view)) {

    // Add class to each row for custom styling.
    $style_plugin = $view->style_plugin;
    if (empty($style_plugin->options['row_class'])) {
      $style_plugin->options['row_class'] = '';
    }
    $style_plugin->options['row_class'] = trim($style_plugin->options['row_class'] . ' resource-list--row');

    // Render the "result" block content with a custom wrapper around it (as it
    // renders without a wrapper by default).
    if (!!($handler = $view->display_handler->getHandler('header', 'result'))) {
      $handler->options['content'] =
        '<div class="results-header">'
        . $handler->options['content']
        . '</div>';
      $render = $handler->render();

      // Content in "attachment_before" renders between the exposed form and the
      // query results.
      $view->attachment_before[] = $render;

      // Re-render the "result" block with no content so that it will display
      // nothing in the header area.
      $handler->options['content'] = '';
      $handler->render();
    }
  }
}
