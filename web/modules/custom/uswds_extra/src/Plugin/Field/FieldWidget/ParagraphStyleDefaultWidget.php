<?php

namespace Drupal\uswds_extra\Plugin\Field\FieldWidget;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * @FieldWidget(
 *  id = "uswds_extra_paragraph_style_widget",
 *  label = @Translation("Default Widget"),
 *  field_types = {
 *    "uswds_extra_paragraph_style"
 *  }
 * )
 */
class ParagraphStyleDefaultWidget extends ParagraphStyleBaseWidget {
  const VALUE_SEPARATOR = '||';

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

    $element += [
      'style' => [
        '#title' => t('Styles'),
        '#description' => t('Choose style, size, container and background that gets applied to this field'),
        '#type' => 'select',
        '#options' => $avaliableStyles,
        '#default_value' => $styles,
        '#multiple' => true,
        '#element_validate' => [[static::class, 'availableStyleValidateCallback']],
      ],
    ];

    return  $element;
  }
}
