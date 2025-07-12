<?php

namespace Drupal\uswds_hrsa_module\Plugin\FormAlter;

use Drupal\Core\Form\FormStateInterface;
use Drupal\pluginformalter\Annotation\FormAlter;
use Drupal\pluginformalter\Plugin\FormAlterBase;

/**
 * Class BookEntityFormAlter.
 *
 * @FormAlter(
 *   id = "uswds_hrsa_module_book_node_form_alter",
 *   label = @Translation("Altering book node form."),
 *   form_id = {
 *    "node_book_edit_form"
 *   },
 * )
 *
 * @package Drupal\uswds_hrsa_module\Plugin\FormAlter
 */
class BookEntityFormAlter extends FormAlterBase {

  /**
   * {@inheritdoc}
   *
   * Modify the two possible link fields to only show when their respective
   * option is selected from the Type radio buttons.
   */
  public function formAlter(array &$form, FormStateInterface $form_state, $form_id) {
    $identifier = ':input[name="field_book_custom_toc[value]"]';

    $form['field_book_custom_toc_content']['#states'] = [
      'visible' => [
        $identifier => ['checked' => TRUE],
      ]
    ];
  }

}
