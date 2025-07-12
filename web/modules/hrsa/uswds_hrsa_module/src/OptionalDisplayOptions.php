<?php

declare(strict_types=1);

namespace Drupal\uswds_hrsa_module;

use Drupal\Component\Utility\Html;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides information on the alert styles.
 */
class OptionalDisplayOptions {

  public static function getOptions() {
    $blocks = \Drupal::service('entity_type.manager')->getStorage('block')->loadMultiple();
    $return = [];
    foreach ($blocks as $id => $block) {
      $visibility = $block->getVisibility();
      if (
        !empty($visibility['optional_display'])
        && !!$visibility['optional_display']['optional_display']
      ) {
        $key = 'show';
        if (!!$visibility['optional_display']['optional_display_default_hide']) {
          $key = 'hide';
        }
        $return[$key][$id] =
          (
            !empty($visibility['optional_display']['optional_display_override_title'])
              ? $visibility['optional_display']['optional_display_override_title']
              : $block->label()
          )
          . ' ('
          . $block->getRegion()
          . (
            $visibility['optional_display']['optional_display_show_theme']
              ? ' ~ ' . $block->getTheme()
              : ''
          )
          . ')';
      }
    }
    return $return;
  }

  /**
   * Fetch list of blocks that are visible by default and available to be hidden.
   *
   * @return array
   *   Array of all blocks available to be hidden.
   */
  public static function makeVisibleOptions(): array {
    $options = self::getOptions();
    return !empty($options['show']) ? $options['show'] : [];
  }

  /**
   * Fetch list of blocks that are hidden by default and available to be shown.
   *
   * @return array
   *   Array of all blocks available to be shown.
   */
  public static function makeHiddenOptions(): array {
    $options = self::getOptions();
    return !empty($options['hide']) ? $options['hide'] : [];
  }

  /**
   * Fetch the basic fields used to run the selection process on entities.
   *
   * @return array BaseFieldDefinition
   */
  public static function fetchFieldDefinitions(): array {
    return [
      'field_hrsa_optional_block_hide' => BaseFieldDefinition::create('list_string')
        ->setLabel(new TranslatableMarkup('Optional Block Hide'))
        ->setDescription(new TranslatableMarkup('Select blocks to hide on this page.'))
        ->setSettings([
          'allowed_values_function' => '\Drupal\uswds_hrsa_module\OptionalDisplayOptions::makeVisibleOptions',
        ])
        ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED)
        ->setDisplayOptions('form', [
          'type' => 'options_buttons',
          'weight' => 1,
        ])
        ->setDisplayOptions('view', [
          'region' => 'hidden',
        ])
        ->setDisplayConfigurable('form', FALSE)
        ->setDisplayConfigurable('view', FALSE)
        ->setRequired(FALSE)
        ->setTranslatable(TRUE),
      'field_hrsa_optional_block_display' => BaseFieldDefinition::create('list_string')
        ->setLabel(new TranslatableMarkup('Optional Block Display'))
        ->setDescription(new TranslatableMarkup('Select blocks to display on this page.'))
        ->setSettings([
          'allowed_values_function' => '\Drupal\uswds_hrsa_module\OptionalDisplayOptions::makeHiddenOptions',
        ])
        ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED)
        ->setDisplayOptions('form', [
          'type' => 'options_buttons',
          'weight' => 1,
        ])
        ->setDisplayOptions('view', [
          'region' => 'hidden',
        ])
        ->setDisplayConfigurable('form', FALSE)
        ->setDisplayConfigurable('view', FALSE)
        ->setRequired(FALSE)
        ->setDisplayOptions('form', [
          'type' => 'options_buttons',
          'weight' => 2,
        ])
        ->setTranslatable(TRUE)
    ];
  }

}
