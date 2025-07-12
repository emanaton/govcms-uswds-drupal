<?php

namespace Drupal\uswds_hrsa_module\Plugin\FormAlter;

use Drupal\Core\Form\FormStateInterface;
use Drupal\pluginformalter\Annotation\ParagraphsFormAlter;
use Drupal\pluginformalter\Plugin\FormAlterBase;

/**
 * Class HrsaCalloutKeyInfoParagraphFormAlter.
 *
 * @ParagraphsFormAlter(
 *   id = "uswds_hrsa_module_paragraphs_form_alter",
 *   label = @Translation("Altering paragraphs form."),
 *   paragraph_type = {
 *    "hrsa_callout_key_info"
 *   },
 * )
 *
 * @package Drupal\uswds_hrsa_module\Plugin\FormAlter
 */
class HrsaCalloutKeyInfoParagraphFormAlter extends FormAlterBase {

  /**
   * {@inheritdoc}
   *
   * Modify the two possible link fields to only show when their respective
   * option is selected from the Type radio buttons.
   */
  public function formAlter(array &$form, FormStateInterface $form_state, $form_id) {
    // If the #parents array isn't populated, then this is probably a preview
    // being generated, and in any case we cannot set a state variable without
    // knowing what the parents path is.
    if (empty($form['subform']['#parents'])) {
      return;
    }

    // Create array of parents up to this paragraph's subform position, and then
    // append the Type field in order to build out a complete form name to
    // target; e.g. field_hrsa_row_content[0][subform][icon_bg_image]
    $parents = $form['subform']['#parents'];
    $parents[] = 'icon_bg_image';

    $identifier =
      $parents[0]
      . '['. implode('][', array_slice($parents, 1)) . ']';
    $identifier = ':input[name="' . $identifier . '"]';

    // Only show the "Custom Icon" file upload control when the custom icon
    // option is selected.
    $form['subform']['custom_icon']['#states'] = [
      'visible' => [
        $identifier => ['value' => 'custom_icon'],
      ]
    ];
  }

}
