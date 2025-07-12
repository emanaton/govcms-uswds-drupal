<?php

namespace Drupal\uswds_hrsa_module\Plugin\Field\FieldWidget;

use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Base widget class that should be used by other widgets of this
 * uswds_hrsa_paragrahh_style field type.
 */
abstract class ParagraphStyleBaseWidget extends WidgetBase {
  const VALUE_SEPARATOR = '||';

  /**
   * Provide shared container.
   *
   * @return array
   */
  protected function getElementContainer() {
    return [
      '#type' => 'details',
      '#collapsible' => true,
      '#collapsed' => true,
    ];
  }

  /**
   * Provides shared wrapper element.
   *
   * @param string $default
   * @return array
   */
  protected function getElementWrapper($default = '') {
    return [
      'wrapper' => [
        '#title' => t('Wrapper'),
        '#description' => t("Choose a container that wraps around this field."),
        '#type' => 'select',
        '#options' => [
          'container' => t('Container'),
          'grid' => t('Grid')
        ],
        '#empty_option' => t('Choose a wrapper'),
        '#default_value' => $default,
      ],
    ];
  }

  /**
   * Parse available styles string into grouped options for select
   *
   * @param string|null $styleStr
   * @return array
   */
  protected function getAvailableStyles(string|null $styleStr): array {
    if (empty($styleStr)) {
      return [];
    }

    $options = [];

    foreach (explode("\n", $styleStr) as $line) {
      if (empty(trim($line))) {
        continue;
      }

      [$value, $label] = explode(':', $line);
      [$group, $name] = explode('--', $value);
      $group = !empty($group) ? $group : 'default';
      $groupName = ucfirst($group);

      if (!isset($options[$groupName])) {
        $options[$groupName] = [];
      }

      $options[$groupName]["$group--$name"] = $label;
    }

    return array_filter($options);
  }

  public static function availableStyleValidateCallback(&$element, FormStateInterface $form_state, &$complete_form) {
    $styles = $form_state->getValue($element['#parents']);

    // Turn array of values into serialzed data
    if (is_array($styles)) {
      $values = serialize(array_keys($styles));

      $form_state->setValue($element['#parents'], $values);
    }
  }
}
