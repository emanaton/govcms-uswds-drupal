<?php

namespace Drupal\uswds_hrsa_module\Plugin\Field\FieldWidget;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Form\FormStateInterface;

/**
 * @FieldWidget(
 *  id = "uswds_hrsa_paragrahh_style_radio_widget",
 *  label = @Translation("Radio Widget"),
 *  field_types = {
 *    "uswds_hrsa_paragrahh_style"
 *  }
 * )
 */
class ParagraphStyleRadioWidget extends ParagraphStyleDefaultWidget {

  /**
   * @inheritDoc
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state) {
    $styles = isset($items[$delta]->style) ? $items[$delta]->style : '';
    $styles = !empty($styles) ? unserialize($styles) : [];
    $wrapper = isset($items[$delta]->wrapper) ? $items[$delta]->wrapper : '';

    // Get available styles as options for dropdown
    $avaliableStyles = $this->getAvailableStyles($this->fieldDefinition->getSetting('available_styles'));

    $element += $this->getElementContainer();
    $element += $this->getElementWrapper($wrapper);

    $emptyOption = ['' => t('- None -')];

    // Split style options into radio groups
    $groupKeys = [];
    foreach ($avaliableStyles as $group => $options) {
      $selected = array_filter($styles, fn($s) => in_array($s, array_keys($options)));
      $groupKey = strtolower($group);
      $groupKeys[] = $groupKey;
      $selectedOptions = '';

      if (!empty($selected)) {
        $selectedOptions = $groupKey === 'container' ? $selected : reset($selected);
      } else {
        $selectedOptions = $groupKey === 'container' ? [] : '';
      }

      $element += [
        "group--{$groupKey}" => [
          '#title' => $group,
          '#description' => $this->getGroupDescription($groupKey),
          '#type' => $groupKey === 'container' ? 'checkboxes' : 'radios',
          '#options' => $emptyOption + $options,
          '#default_value' => $selectedOptions,
          '#required' => false,
        ]
      ];
    }

    // Dummy element to pass on style value to form submit handler
    $element += [
      'style' => [
        '#type' => 'hidden',
        '#default_value' => $items[$delta]->style,
      ],
    ];

    // Element to store style groups so we can retrieve their value
    $element += [
      'groups' => [
        '#type' => 'hidden',
        '#default_value' => serialize($groupKeys),
        '#element_validate' => [[static::class, 'availableStyleValidateCallback']],
      ],
    ];

    return  $element;
  }

  protected function getGroupDescription($group) {
    switch ($group) {
      case 'style':
        return t('Choose a special predefined style.');
      case 'size':
        return t('Choose container size.');
      case 'container':
        return t('Choose container property.');
      case 'background':
        return t('Choose container background.');
    }
  }

  public static function availableStyleValidateCallback(&$element, FormStateInterface $form_state, &$complete_form) {
    $groups = $form_state->getValue($element['#parents']);

    if (!empty($groups)) {
      // Get array keys to retrieve and see form value
      $parents = $element['#parents'];
      array_pop($parents);

      $groups = unserialize($groups);
      $styles = [];

      foreach ($groups as $group) {
        $groupKey = $parents;
        $groupKey[] = "group--{$group}";

        $style = $form_state->getValue($groupKey);
        if (!empty($style)) {
          if (is_array($style)) {
            $styles = array_merge($styles, array_filter($style, fn($item) => !empty($item)));
          } else {
            $styles[] = $style;
          }
        }
      }

      $styleKey = $parents;
      $styleKey[] = 'style';
      $form_state->setValue($styleKey, serialize(array_values($styles)));
    }
  }
}
