<?php

/**
 * @file
 * Node preprocessing.
 */

use \Drupal\Core\Cache\Cache;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Link;
use Drupal\Core\Url;

/**
 * Implements theme_preprocess_HOOK()
 */
function uswds_hrsa_custom_preprocess_node__blog_author(&$variables) {
  $node = $variables['node'];
  $fields_used_in_title = [
    'field_first_name',
    'field_middle_name',
    'field_last_name',
  ];

  $title_chunks = [];
  foreach ($fields_used_in_title as $field) {
    if (!empty($node->{$field}->value)) {
      $title_chunks[] = $node->{$field}->value;
    }
  }

  $credential = '';
  if (!empty($node->field_credentials->value)) {
    $creds = explode(',', $node->field_credentials->value);
    $credential = !empty($creds) ? ', ' . $creds[0] : '';
  }

  $variables['title'] = rtrim(implode(' ', $title_chunks) . $credential);

}

/**
 * Implements theme_preprocess_HOOK()
 */
function uswds_hrsa_custom_preprocess_node__blog(&$variables) {
  $teaser_view = $variables['view_mode'] == 'resource_teaser';
  $node = $variables['node'];
  if (empty($node->field_authors_4)) {
    return;
  }
  $authors = $node->field_authors_4->referencedEntities();

  $title_links = [];
  $cache_tags = [];
  foreach ($authors as $author) {
    /** @var \Drupal\node\NodeInterface $author */
    // Get link html.
    $title_links[] = $author->toLink()->toString()->__toString();
    $cache_tags = Cache::mergeTags($cache_tags, $author->getCacheTags());
    // For teaser view, we only show the first author.
    if ($teaser_view) {
      break;
    }
  }

  // Handling a series of authors. When one author, we print the author, when
  // two we print the author with 'and' between. When more than two, we print
  // commas between the beginning items and end with ', and'.
  if (count($title_links) == 1 || $teaser_view) {
    $markup = array_shift($title_links);
  }
  elseif (count($title_links) > 2) {
    $last_author_name = array_pop($title_links);
    $author_links = implode(', ', $title_links);
    $markup = $author_links . ', and ' . $last_author_name;
  }
  else {
    $markup = $author_links = implode(' and ', $title_links);
  }

  $variables['author_names'] = [
    '#markup' => $markup,
    '#prefix' => '<span>',
    '#suffix' => '</span>',
    '#cache' => [
      'tags' => $cache_tags,
    ],
  ];
}

/**
 * Implements hook_preprocess_HOOK().
 */
function uswds_hrsa_custom_preprocess_node__hrsa_press_release(&$variables) {
  $node = $variables['node'];
  if ($admin_field_value = $node->get('hrsa_pr_administration')->getValue()) {
    $variables['administration'] = $admin_field_value[0]['value'];
  }
  if ($external_url = $node->get('hrsa_pr_resource_link')->getValue()) {
    $variables['external_url'] = $external_url[0]['uri'];
  }
  $variables['pr_title'] = $node->getTitle();
}

/**
 * Implements hook_preprocess_HOOK().
 */
function uswds_hrsa_custom_preprocess_node__funding_opportunity(&$variables) {
  $node = $variables['node'];

  if ($name_field_value = $node->get('field_name')->getValue()) {
    $variables['fo_name'] = $name_field_value[0]['value'];
  }

  if ($link_field_value = $node->get('field_grant_award_link')->getValue()) {
    $variables['fo_link'] = $link_field_value[0]['value'];
  }

  if ($deadline_field_value = $node->get('field_supplementaldeadline')->getValue()) {
    $variables['fo_deadline'] = $deadline_field_value[0]['value'];
  }

  $variables['fo_title'] = $node->getTitle();
}
