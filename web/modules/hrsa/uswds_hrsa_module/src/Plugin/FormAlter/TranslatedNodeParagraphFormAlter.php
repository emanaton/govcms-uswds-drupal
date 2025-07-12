<?php

namespace Drupal\uswds_hrsa_module\Plugin\FormAlter;

use Drupal\Core\Form\FormStateInterface;
use Drupal\pluginformalter\Annotation\ParagraphsFormAlter;
use Drupal\pluginformalter\Plugin\FormAlterBase;

/**
 * Class TranslatedNodeParagraphFormAlter.
 *
 * @ParagraphsFormAlter(
 *   id = "uswds_hrsa_module_paragraphs_form_alter",
 *   label = @Translation("Altering paragraphs form."),
 *   paragraph_type = {
 *    "hrsa_translated_node"
 *   },
 * )
 *
 * @package Drupal\uswds_hrsa_module\Plugin\FormAlter
 */
class TranslatedNodeParagraphFormAlter extends FormAlterBase {

  /**
   * {@inheritdoc}
   *
   * Modify the two possible link fields to only show when their respective
   * option is selected from the Type radio buttons.
   */
  public function formAlter(array &$form, FormStateInterface $form_state, $form_id) {
    // Create array of parents up to this paragraph's subform position, and then
    // append the Type field in order to build out a complete form name to
    // target.
    $parents = $form['subform']['#parents'];
    $parents[] = 'field_reference_type';

    $identifier =
      $parents[0]
      . '['. implode('][', array_slice($parents, 1)) . ']';
    $identifier = ':input[name="' . $identifier . '"]';

    $form['subform']['field_hrsa_translated_link']['#states'] = [
      'visible' => [
        $identifier => ['value' => 'path'],
      ]
    ];

    $form['subform']['field_hrsa_translated_node']['#states'] = [
      'visible' => [
        $identifier => ['value' => 'lookup'],
      ]
    ];
  }

}
