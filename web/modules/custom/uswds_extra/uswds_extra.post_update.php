<?php

/**
 * This commented out file is being kept for documentation/example purposes
 */

// Use post_update hooks for preforming updates to data, e.g, entities.
// Executed after all hook_update_N() implementations
// Runs before config is imported.
// At this stage Drupal is already fully loaded so you can use any API as you wish.

// hook_post_update_NAME()

// function hook_post_update_NAME(&$sandbox) {
//     // Example of updating some content.
//     $node = \Drupal\node\Entity\Node::load(123);
//     $node->setTitle('foo');
//     $node->save();
//     $result = t('Node %nid saved', [
//         '%nid' => $node->id(),
//     ]);
//     // Example of updating some config.
//     if (\Drupal::moduleHandler()->moduleExists('taxonomy')) {
//         // Update the dependencies of all Vocabulary configuration entities.
//         \Drupal::classResolver(\Drupal\Core\Config\Entity\ConfigEntityUpdater::class)->update($sandbox, 'taxonomy_vocabulary');
//     }
//     return $result;
// }
