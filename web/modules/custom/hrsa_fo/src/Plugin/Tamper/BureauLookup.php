<?php

namespace Drupal\hrsa_fo\Plugin\Tamper;

use Drupal\Core\Form\FormStateInterface;
use Drupal\tamper\Exception\TamperException;
use Drupal\tamper\TamperableItemInterface;
use Drupal\tamper\TamperBase;
use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\taxonomy\Entity\Term;

/**
 * Plugin implementation for convert_encoding.
 *
 * @Tamper(
 *   id = "bureau_lookup",
 *   label = @Translation("Bureau Lookup"),
 *   description = @Translation("Looks up Bureau term id from code."),
 *   category = "HRSA"
 * )
 */
class BureauLookup extends TamperBase {

  // local cache used to optimize code lookup process
  protected $tid_cache = [];

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    $config = parent::defaultConfiguration();

    return $config;
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {

    $options = array();
    $vocabularies = Vocabulary::loadMultiple();
    foreach ($vocabularies as $vid => $vocabulary) {
      $options[$vid] = $vocabulary->label();
    }
    $form['vocabulary'] = array(
      '#type' => 'select',
      '#title' => t('Vocabulary'),
      '#default_value' => $this->getSetting('vocabulary'),
      '#options' => $options,
      '#required' => TRUE,
      '#description' => t('The vocabulary which this field attached to.'),
    );

    $form['field_machine_name'] = array(
      '#type' => 'textfield',
      '#title' => t('Field machine name'),
      '#default_value' => $this->getSetting('field_machine_name'),
      '#required' => TRUE,
    );

    return $form;

  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    parent::submitConfigurationForm($form, $form_state);
    $this->setConfiguration([
      'vocabulary' => $form_state->getValue('vocabulary'),
      'field_machine_name' => $form_state->getValue('field_machine_name'),
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function tamper($data, TamperableItemInterface $item = NULL) {
    $vocabulary = $this->getSetting('vocabulary');
    $field_machine_name = $this->getSetting('field_machine_name');
    if (empty($this->tid_cache)) {

      if (!isset($vocabulary) || !isset($field_machine_name)) {
        throw new TamperException('You must set vocabulary and field machine name in tamper setting.');
      }

      $query = \Drupal::entityQuery('taxonomy_term');
      $query->condition('vid', $vocabulary)->accessCheck(FALSE);;
      $tids = $query->execute();
      $terms = Term::loadMultiple($tids);

      foreach ($terms as $term) {
        if ($code = $term->{$field_machine_name}->value) {
          $this->tid_cache[$code] = $term->id();
        }
      }
    }

    if (!array_key_exists($data, $this->tid_cache)) {
      throw new TamperException(t(
        'Bureau Lookup Error: The value @value was not found in any @vocabulary vocabulary term\'s @field field.',
        [
          '@value' => $data,
          '@vocabulary' => $vocabulary,
          '@field' => $field_machine_name,
        ]
      ));
    }

    return $this->tid_cache[$data];
  }

}
