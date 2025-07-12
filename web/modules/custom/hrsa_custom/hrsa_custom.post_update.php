<?php

/**
 * @file
 * Post-update scripts for HRSA Custom.
 */

/**
 * Implementations of hook_post_update_NAME().
 */

/**
 * Copy existing HRSA Hero body content to new field.
 */
function hrsa_custom_post_update_8001(&$sandbox) {
  _hrsa_custom_copy_hrsa_hero_field_values($sandbox, 'hrsa_hero', 'field_hrsa_callout_text', 'field_hrsa_callout_content', 'paragraph');
}

/**
 * Copies the value from one field to another empty field.
 *
 * ref: https://atendesigngroup.com/articles/programmatically-copy-field-data-drupal-8
 *
 * @param array $sandbox
 * The batch operation sandbox.
 * @param string $bundle
 * The entity bundle.
 * @param string|array $source_fields
 * The source field name.
 * @param string $dest_field
 * The destination field.
 * @param string $entity_type
 * Optional; defaults to 'node'. The entity type.
 * @param int $nodes_per_batch
 * Optional; defaults to 20. The amount of nodes to update at a given time.
 */
function _hrsa_custom_copy_hrsa_hero_field_values(array &$sandbox, $bundle, $source_fields, $dest_field, $entity_type = 'node', $nodes_per_batch = 20) {
  $storage = \Drupal::entityTypeManager()->getStorage($entity_type);
  if (!is_array($source_fields)) {
    $source_fields = [$source_fields];
  }
  // Initialize some variables during the first pass through.
  if (!isset($sandbox['total'])) {
    $query = $storage->getQuery()
      ->condition('type', $bundle)
      ->notExists($dest_field)
      ->accessCheck(FALSE);
    $orGroup = $query->orConditionGroup();
    foreach ($source_fields as $source_field) {
      $orGroup->exists($source_field);
    }
    $query->condition($orGroup);

    $nids = $query->execute();

    $sandbox['total'] = count($nids);
    $sandbox['ids'] = array_chunk($nids, $nodes_per_batch);
    $sandbox['current'] = 0;
  }

  if ($sandbox['total'] == 0) {
    $sandbox['#finished'] = 1;
    return;
  }

  $nids = array_shift($sandbox['ids']);
  $nodes = $storage->loadMultiple($nids);

  /* @var $node \Drupal\node\NodeInterface $node */
  foreach ($nodes as $node) {
    // find the first non-empty field provided, and use that as the source.
    foreach ($source_fields as $source_field) {
      if (empty($node->$source_field->value)) {
        continue;
      }
      $node->$dest_field->value = $node->$source_field->value;
      $node->$dest_field->format = (
        empty($node->$source_field->format)
        ? 'plain_text'
        : $node->$source_field->format
      );
      $node->save();
      break;
    }
    $sandbox['current']++;
  }

  $sandbox['#finished'] = min(($sandbox['current'] / $sandbox['total']), 1);
}
