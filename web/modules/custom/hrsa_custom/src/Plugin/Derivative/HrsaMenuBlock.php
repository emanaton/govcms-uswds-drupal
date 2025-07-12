<?php

namespace Drupal\hrsa_custom\Plugin\Derivative;

use Drupal\system\Plugin\Derivative\SystemMenuBlock;

/**
 * Provides block plugin definitions for HRSA custom menus.
 *
 * Extends the system menu block derivative to prefix all menu block admin
 * labels with "HRSA - " for better organization and identification in the
 * blocks administration UI.
 *
 * @see \Drupal\hrsa_custom\Plugin\Block\HrsaMenuBlock
 */
class HrsaMenuBlock extends SystemMenuBlock {

  /**
   * {@inheritdoc}
   */
  public function getDerivativeDefinitions($base_plugin_definition): array {
    // Get the base derivatives from the parent implementation.
    $derivatives = parent::getDerivativeDefinitions($base_plugin_definition);

    // Modify each derivative to add the HRSA prefix to admin labels.
    foreach ($derivatives as $menu => &$derivative) {
      if (isset($derivative['admin_label'])) {
        $derivative['admin_label'] = 'HRSA - ' . $derivative['admin_label'];
      }
    }

    return $derivatives;
  }
}
