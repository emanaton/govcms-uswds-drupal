<?php

/**
 * @file
 * Primary module hooks for hrsa_fo module.
 *
 * @DCG
 * This file is no longer required in Drupal 8.
 * @see https://www.drupal.org/node/2217931
 */


/**
 * Implementation of hook_views_data_alter().
 *
 * Extend the extant Supplemental Deadline field, providing a boolean field to
 * display and filter on whether the deadline has passed or not.
 */
function hrsa_fo_views_data_alter(array &$data) {
echo '';
}

/**Display the 'Open' or 'Closed' status of the Funding Opportunity based on the deadline date.
 * Implements hook_views_data().
 */
function hrsa_fo_views_data() {
  $data = [];

  $additions = [
    'title' => t('Opportunity Status'),
    'group' => t('Content'),
    'field' => [
      'title' => t('Opportunity Status'),
      'help' => t('Display the "Open" or "Closed" status of the Funding Opportunity based on the deadline date.'),
      'field' => 'field_supplementaldeadline',
      'id' => 'hrsa_fo_opportunity_status_field',
    ],
    'filter' => [
      'title' => t('Funding Opportunity Status'),
      'help' => t('Filters the "Open" or "Closed" status of the Funding Opportunity based on the deadline date.'),
      'field' => 'field_supplementaldeadline',
      'id' => 'hrsa_fo_opportunity_status_filter'
    ],
  ];

  $data['search_api_index_funding_opportunity']['hrsa_fo_opportunity_status_field'] = $additions;
  $additions['filter']['field'] .= '_value';
  $data['node__field_supplementaldeadline']['hrsa_fo_opportunity_status_field'] = $additions;

  return $data;
}
