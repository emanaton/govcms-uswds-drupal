<?php

namespace Drupal\hrsa_fo\Plugin\Tamper;

use Drupal\Core\Form\FormStateInterface;
use Drupal\hrsa_fo\HrsaTamperBase;
use Drupal\tamper\TamperableItemInterface;

/**
 * Plugin implementation for fixing HRSA date values.
 *
 * @Tamper(
 *   id = "fix_date",
 *   label = @Translation("Fix Date"),
 *   description = @Translation("Fix date formats for FO imports."),
 *   category = "HRSA"
 * )
 */
class FixDate extends HrsaTamperBase {

  const SETTING_DATE_FORMAT = 'date_format';
  const SETTING_DATE_FORMAT_DEFAULT = 'Y-m-d';

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    $config = parent::defaultConfiguration();
    $config[self::SETTING_DATE_FORMAT] = self::SETTING_DATE_FORMAT_DEFAULT;
    return $config;
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {

    $form[self::SETTING_DATE_FORMAT] = [
      '#type' => 'textfield',
      '#title' => $this->t('Date Format'),
      '#default_value' => $this->getSetting(self::SETTING_DATE_FORMAT),
      '#description' => $this->t('The php date() format to apply to this field as it\'s imported.'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    parent::submitConfigurationForm($form, $form_state);
    $this->setConfiguration([
      self::SETTING_DATE_FORMAT => $form_state->getValue(self::SETTING_DATE_FORMAT),
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function tamper($data, TamperableItemInterface $item = NULL) {
    if (
      !!$data
      && is_string($data)
    ) {
      if (
        !($date_format = $this->getSetting(self::SETTING_DATE_FORMAT))
      ) {
        $date_format = self::SETTING_DATE_FORMAT_DEFAULT;
      }
      $data = date($date_format, strtotime($data));
    }

    return $data;
  }

}
