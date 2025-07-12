<?php

namespace Drupal\uswds_hrsa_module\Plugin\Field\FieldType;

use Drupal\Component\Utility\Html;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\TypedData\DataDefinition;
use Drupal\Core\TypedData\ListDataDefinition;

/**
 * Provides a field that can be used to store information about styling options
 * of another field
 *
 * @FieldType(
 *   id = "uswds_hrsa_paragrahh_style",
 *   label = @Translation("Paragraph Style"),
 *   default_widget = "uswds_hrsa_paragrahh_style_widget",
 *   default_formatter = "",
 *   cardinality = 1
 * )
 */
class ParagraphStyle extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public static function schema(FieldStorageDefinitionInterface $field_definition) {
    return [
      'columns' => [
        'style' => [
          'description' => 'Stores styles, usually translate to css classes',
          'type' => 'blob',
          'not null' => FALSE,
          'size' => 'big',
        ],
        'wrapper' => [
          'type' => 'varchar',
          'length' => 255,
        ],
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition) {
    $properties = [];

    $properties['style'] = DataDefinition::create('string')
      ->setLabel(t('Style'))
      ->addConstraint('Length', ['max' => 255])
      ->setRequired(false);

    $properties['wrapper'] = DataDefinition::create('string')
      ->setLabel(t('Wrapper'))
      ->addConstraint('Length', ['max' => 255])
      ->setRequired(false);

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public static function defaultFieldSettings() {
    return [
      'available_styles' => "style--promoted-block:Promoted Block - Grid of items usually with yellow background\r\nsize--full-width:Full Width\r\nsize--fluid-width:Fluid Width\r\ncontainer--x-padding-small:Container with small horizontal padding\r\nbackground--hero:Hero/Image Background\r\nbackground--blue:Blue Background\r\nbackground--yellow:Yellow Background\r\nbackground--gray:Gray Background\r\nbackground--blue-gradient:Blue Gradient Background\r\nbackground--yellow-gradient:Yellow Gradient Background\r\nbackground--dark-yellow-gradient:Dark Yellow Gradient Background\r\nbackground--green-yellow-gradient:Dark Green Yellow Gradient Background\r\nbackground--blue-wave-image:Blue Wave Image Background",
    ] + parent::defaultFieldSettings();
  }

  /**
   * {@inheritdoc}
   */
  public function isEmpty() {
    $style = $this->get('style')->getValue();
    $wrapper = $this->get('wrapper')->getValue();

    return ($style === '' || $style === null) &&
      ($wrapper === '' || $wrapper === null);
  }

  /**
   * {@inheritdoc}
   */
  public function fieldSettingsForm(array $form, FormStateInterface $form_state) {
    $element = [];

    $element['available_styles'] = [
      '#title' => t('Available Styles'),
      '#type' => 'textarea',
      '#default_value' => $this->getSetting('available_styles'),
      '#description' => t('One style per line. Sample style: style_name:Style Label'),
      '#element_validate' => [[static::class, 'validateAvailableStyle']],
    ];

    return $element;
  }


  /**
   * Validates that the available styles are valid
   *
   * @param array[] $element
   *   The numeric element to be validated.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The current state of the form.
   * @param array[] $complete_form
   *   The complete form structure.
   */
  public static function validateAvailableStyle(array &$element, FormStateInterface &$form_state, array &$complete_form): void {
    $settingsValue = $form_state->getValue('settings');
    $availableStyleStr = $settingsValue['available_styles'];

    $lines = explode("\n", $availableStyleStr);

    foreach ($lines as $lineNumber => $line) {
      // Skip empty line
      if (empty(trim($line))) {
        continue;
      }

      $parts = explode(':', $line);

      // Make sure there are only 2 parts, style_name and Style Label
      if (count($parts) != 2) {
        $form_state->setError($element, t('Line %line is invalid.', ['%line' => $lineNumber + 1]));
        return;
      }

      // Check for missing value
      if (empty(trim($parts[0])) || empty(trim($parts[1]))) {
        $form_state->setError($element, t('style_name and/or Style Label on line %line is missing.', ['%line' => $lineNumber + 1]));
        return;
      }

      // Make sure it's valid css class
      if ($parts[0] !== Html::getClass($parts[0])) {
        $form_state->setError($element, t('style_name on line %line is invalid. Only lowercase letters, numbers and dashes are supported.', ['%line' => $lineNumber + 1]));
        return;
      }
    }
  }
}
