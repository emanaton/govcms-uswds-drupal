<?php

namespace Drupal\uswds_extra\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure uswds_extra settings for this site.
 */
class UswdsExtraSettings extends ConfigFormBase {

  /**
   * Config settings.
   *
   * @var string
   */
  const SETTINGS = 'uswds_extra.uswds_extra_settings';

  /**
   * Constructs a \Drupal\system\ConfigFormBase object.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The factory for configuration objects.
   */
//  public function __construct(ConfigFactoryInterface $config_factory) {
//    parent::__construct($config_factory);
//  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'uswds_uswds_extra_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return [
      static::SETTINGS,
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config(static::SETTINGS);

    $form['uswds_extra_settings_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . t('The following settings are unique to this site and used in various capacities.') .  '</div>',
    ];

    $form['uswds_extra_settings_urls'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Site URLs'),
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_urls_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . $this->t('Base URLs to the various site instances.') .  '</div>',
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_url_dev'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#element_validate' => [[static::class, 'urlValidate']],
      '#title' => t('Base Development URL'),
      '#default_value' => (($val = $config->get('uswds_extra_settings_url_dev')) ? $val : ''),
      '#description' => t('Enter the fully qualified base URL for this site\'s development instance including a closing slash; e.g. "https://dev-DOMAIN.gov/".'),
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_url_stg'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#element_validate' => [[static::class, 'urlValidate']],
      '#title' => t('Base Stage URL'),
      '#default_value' => (($val = $config->get('uswds_extra_settings_url_stg')) ? $val : ''),
      '#description' => t('Enter the fully qualified base URL for this site\'s stage instance including a closing slash; e.g. "https://stg-DOMAIN.gov/".'),
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_url_prod'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#element_validate' => [[static::class, 'urlValidate']],
      '#title' => t('Base Production URL'),
      '#default_value' => (($val = $config->get('uswds_extra_settings_url_prod')) ? $val : ''),
      '#description' => t('Enter the fully qualified base URL for this site\'s production instance including a closing slash; e.g. "https://prod-DOMAIN.gov/".'),
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_url_aka'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#element_validate' => [[static::class, 'urlValidate']],
      '#title' => t('Base AKA Stage URL'),
      '#default_value' => (($val = $config->get('uswds_extra_settings_url_aka')) ? $val : ''),
      '#description' => t('Enter the fully qualified base URL for this site\'s amamia instance including a closing slash; e.g. "https://ACAMIA-DOMAIN.gov/".'),
    ];

    $form['uswds_extra_settings_urls']['uswds_extra_settings_url_live'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#element_validate' => [[static::class, 'urlValidate']],
      '#title' => t('Base Live URL'),
      '#default_value' => (($val = $config->get('uswds_extra_settings_url_prod')) ? $val : ''),
      '#description' => t('Enter the fully qualified base URL for this site\'s live/published instance including a closing slash; e.g. "https://www.DOMAIN.gov/".'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
//  public function validateForm(array &$form, FormStateInterface $form_state) {
//    parent::validateForm($form, $form_state);
//  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->configFactory->getEditable(static::SETTINGS);
    $values = $form_state->getValues();

    foreach (['dev', 'stg', 'prod', 'aka', 'live', ] as $type) {
      $field_name = 'uswds_extra_settings_url_' . $type;
      $config->set($field_name, $values[$field_name]);
    }

    $config->save();

    parent::submitForm($form, $form_state);
  }

  /**
   * Form element validation handler to check for valid URLs.
   */
  public static function urlValidate(&$element, FormStateInterface $form_state) {

    static $regex =
      '/^'
      . '((https?)\:\/\/)?'
      . '([a-z0-9+!*(),?&=\$_.-]+(\:[a-z0-9+!*(),?&=\$_.-]+)?@)?'
      . '([a-z0-9-.]*)\.([a-z]{2,3})'
      . '(\:[0-9]{2,5})?'
      . '(\/([a-z0-9+\$_-]\.?)+)*\/?'
      . '(\?[a-z+&\$_.-][a-z0-9:@&%=+\/\$_.-]*)?'
      . '(#[a-z_.-][a-z0-9+\$_.-]*)?'
      . '$/i';

    if (
      !filter_var($element['#value'], FILTER_VALIDATE_URL)
      || !preg_match($regex, $element['#value'])
    ) {
      $form_state->setErrorByName($element['#name'], t('A valid URL must be provided.'));
    }
    elseif (!preg_match('/\/$/', $element['#value'])) {
      $form_state->setErrorByName($element['#name'], t('The URL must end in a slash.'));
    }
  }

}
