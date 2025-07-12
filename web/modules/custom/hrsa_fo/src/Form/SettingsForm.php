<?php

namespace Drupal\hrsa_fo\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\feeds\Entity\Feed;

/**
 * Configure hrsa_fo settings for this site.
 */
class SettingsForm extends ConfigFormBase {

  /**
   * Config settings.
   *
   * @var string
   */
  const SETTINGS = 'hrsa_fo.settings';

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'hrsa_fo_settings';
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
    $config = $this->config('hrsa_fo.settings');

    $form['fo_feeds_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . t('All of the settings on this page are stored in config, so will be reset back to their default values on the next config import. You can change values here for testing purposes, but to make them permanent a dev will need to export those changes to update the config.') . '</div>',
    ];

    $form['fo_feeds_soap_cred_group'] = [
      '#type' => 'fieldset',
      '#title' => t('SOAP Credentials'),
      '#collapsible' => FALSE,
      '#collapsed' => FALSE,
    ];

    $form['fo_feeds_soap_cred_group']['fo_feeds_soap_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . t('Credentials for making HRSA SOAP requests.') . '</div>',
    ];

    $form['fo_feeds_soap_cred_group']['fo_feeds_soap_wsdl'] = [
      '#type' => 'textfield',
      '#title' => t('WSDL'),
      '#default_value' => $config->get('fo_feeds_soap_wsdl'),
      '#description' => t('URL to the HRSA WSDL.'),
    ];

    $form['fo_feeds_soap_cred_group']['fo_feeds_soap_service_id'] = [
      '#type' => 'textfield',
      '#title' => t('Service ID'),
      '#default_value' => $config->get('fo_feeds_soap_service_id'),
      '#description' => t('The service ID to use when making SOAP requests.'),
    ];

    $form['fo_feeds_soap_cred_group']['fo_feeds_soap_password'] = [
      '#type' => 'password',
      '#title' => t('Password'),
      '#default_value' => $config->get('fo_feeds_soap_password'),
      '#description' => t('The password to use when making SOAP requests. Note that this field will be blank even when a value is stored; enter a new value and save the form to override it.'),
    ];

    $form['fo_feeds_soap_cred_group']['fo_feeds_soap_hash_method'] = [
      '#type' => 'select',
      '#title' => t('Hash Method'),
      '#default_value' => $config->get('fo_feeds_soap_hash_method'),
      '#options' => [
        'sha1' => 'SHA1',
        'sha512' => 'SHA512',
      ],
      '#description' => t('The hash method to use when passing the password in the SOAP call.'),
    ];

    $form['fo_feeds_soap_conf_group'] = [
      '#type' => 'fieldset',
      '#title' => t('SOAP Import Configuration'),
      '#collapsible' => FALSE,
      '#collapsed' => FALSE,
    ];

    $form['fo_feeds_soap_conf_group']['fo_feeds_soap_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . t('Configuration of the SOAP import.') . '</div>',
    ];

    $title_args = [
      '@year' => date('Y'),
    ];
    $form['fo_feeds_soap_conf_group']['fo_feeds_soap_years_past'] = [
      '#type' => 'select',
      '#title' => t(
        'Number to years to go back from the current year (i.e. @year)?',
        $title_args
      ),
      '#options' => $this->fo_feeds_get_year_options(-10),
      '#default_value' => (
        !!($val = $config->get('fo_feeds_soap_years_past'))
        || $val === '0'
          ? $val
          : -3
      ),
      '#description' => t('Select the number of years past to import each time.'),
    ];

    $form['fo_feeds_soap_conf_group']['fo_feeds_soap_years_future'] = [
      '#type' => 'select',
      '#title' => t(
        'Number to years in future from the current year (i.e. @year)?',
        $title_args
      ),
      '#options' => $this->fo_feeds_get_year_options(1),
      '#default_value' => (
        !!($val = $config->get('fo_feeds_soap_years_future'))
        || $val === '0'
          ? $val
          : 1
      ),
      '#description' => t('Select the number of years from now to import each time.'),
    ];

    $form['fo_feeds_import'] = [
      '#type' => 'details',
      '#title' => t('Import'),
      '#open' => TRUE,
    ];

    $query = \Drupal::entityQuery('feeds_feed')
      ->condition('type', 'hrsa_fo')->accessCheck(FALSE);
    $results = $query->execute();

    if (empty($results)) {
      $form['fo_feeds_import']['create_batch'] = [
        '#type' => 'markup',
        '#markup' => t(
          '<p>To import, you must first create a "hrsa_fo" feed importer on @admin_feeds.</p>',
          [
            '@admin_feeds' => Link::createFromRoute('Feeds Admin', 'feeds.admin')->toString(),
          ]
        ),
      ];
    }
    else {
      $options = [];
      foreach ($results as $fid) {
        $options[$fid] = Feed::load($fid)->get('title')->getValue()[0]['value'];
      }

      if (1 == count($options)) {
        $option = array_keys($options);
        $option = array_pop($option);
        $form['fo_feeds_import']['batch_notice'] = [
          '#type' => 'markup',
          '#markup' => t(
            '<p>Import using the <strong>@feed_name</strong> feed.</p>',
            [
              '@feed_name' => $options[$option],
            ]
          ),
        ];
        $form['fo_feeds_import']['use_batch'] = [
          '#type' => 'value',
          '#value' => $option,
        ];

      }
      else {
        $form['fo_feeds_import']['use_batch'] = [
          '#type' => 'select',
          '#options' => $options,
          '#title' => t('Batch'),
          '#description' => t('Select batch to use for import.'),
        ];

      }

      $form['fo_feeds_import']['batch_import'] = [
        '#type' => 'submit',
        '#value' => 'Import',
        '#submit' => ['::batchImport'],
      ];
    }

    $form['fo_feeds_soap_advanced_group'] = [
      '#type' => 'details',
      '#title' => t('Advanced settings'),
      '#description' => t('Utilities for troubleshooting data.'),
      '#open' => TRUE,
    ];

    $form['fo_feeds_soap_advanced_group']['fo_feeds_rewrite_apply_url'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Rewrite Apply Link'),
      '#description' => $this->t('The link to Apply Now got borked on the incoming feed, but we can reconstruct a working URL by stripping the oppId off the end of their URL and putting in a new URL to https://www.grants.gov/search-results-detail/[OP ID]; checking this option enables that change.'),
      '#default_value' => $config->get('fo_feeds_rewrite_apply_url'),
    ];

    $form['fo_feeds_soap_advanced_group']['fo_feeds_debug_limit_items'] = [
      '#type' => 'select',
      '#title' => $this->t('Limit Import'),
      '#description' => $this->t('Enabling this causes only the set number of records to be imported on each import.'),
      '#options' => [
        '0' => 'None',
        '1' => '1',
        '5' => '5',
        '10' => '10',
        '20' => '20',
        '30' => '30',
        '50' => '50',
        '100' => '100',
        '200' => '200',
        '300' => '300',
        '500' => '500',
        '1000' => '1000',
      ],
      '#default_value' => $config->get('fo_feeds_debug_limit_items'),
    ];

    $form['fo_feeds_soap_advanced_group']['fo_feeds_debug_skip_items'] = [
      '#type' => 'select',
      '#title' => $this->t('Skip Import'),
      '#description' => $this->t('Enabling this causes set number of records to be skipped before starting import.'),
      '#options' => [
        '0' => 'None',
        '1' => '1',
        '5' => '5',
        '10' => '10',
        '20' => '20',
        '30' => '30',
        '50' => '50',
        '100' => '100',
        '200' => '200',
        '300' => '300',
        '500' => '500',
        '1000' => '1000',
      ],
      '#default_value' => $config->get('fo_feeds_debug_skip_items'),
    ];

    $form['fo_feeds_soap_advanced_group']['fo_feeds_view_xml'] = [
      '#type' => 'link',
      '#title' => $this->t('Open XML'),
      '#url' => Url::fromRoute('hrsa_fo.export_xml'),
      '#prefix' => '<div>',
      '#suffix' => '</div>',
    ];

    $form['fo_feeds_soap_advanced_group']['fo_feeds_view_csv'] = [
      '#type' => 'link',
      '#title' => $this->t('Open CSV'),
      '#url' => Url::fromRoute('hrsa_fo.export_csv'),
      '#prefix' => '<div>',
      '#suffix' => '</div>',
    ];

    // TODO: Debugging - Add button for one record import.

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    if (empty($form_state->getValue('fo_feeds_soap_wsdl'))) {
      $form_state->setErrorByName('fo_feeds_soap_wsdl', $this->t('The WSDL is required'));
    }
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->configFactory->getEditable(static::SETTINGS)
      ->set('fo_feeds_soap_wsdl', $form_state->getValue('fo_feeds_soap_wsdl'))
      ->set('fo_feeds_soap_service_id', $form_state->getValue('fo_feeds_soap_service_id'))
      ->set('fo_feeds_soap_hash_method', $form_state->getValue('fo_feeds_soap_hash_method'))
      ->set('fo_feeds_soap_years_past', $form_state->getValue('fo_feeds_soap_years_past'))
      ->set('fo_feeds_soap_years_future', $form_state->getValue('fo_feeds_soap_years_future'))
      ->set('fo_feeds_expired_action', $form_state->getValue('fo_feeds_expired_action'))
      ->set('fo_feeds_expired_action', $form_state->getValue('fo_feeds_expired_action'))
      ->set('fo_feeds_rewrite_apply_url', $form_state->getValue('fo_feeds_rewrite_apply_url'))
      ->set('fo_feeds_debug_limit_items', $form_state->getValue('fo_feeds_debug_limit_items'))
      ->set('fo_feeds_debug_skip_items', $form_state->getValue('fo_feeds_debug_skip_items'));

    // Only overwrite the password field if a new password is provided.
    if (!!($password = $form_state->getValue('fo_feeds_soap_password'))) {
      $config->set('fo_feeds_soap_password', $password);
    }

    $config->save();

    parent::submitForm($form, $form_state);
  }

  /**
   * Custom callback to redirect use to batch import form.
   *
   * @param array $form
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   */
  public function batchImport(array &$form, FormStateInterface $form_state) {

    $id = $form_state->getValue('use_batch');
    $return_url = \Drupal\Core\Url::fromRoute('hrsa_fo.settings_form')->toString();
    if (Feed::load($id)->isLocked()) {
      // If the feed is locked, then first go to the unlock page, then redirect
      // to the import page, then redirect back to the admin page.
      $return_url = \Drupal\Core\Url::fromRoute(
        'entity.feeds_feed.import_form',
        [
          'feeds_feed' => $id,
        ],
        ['query' =>
          [
            'destination' => $return_url,
          ]
        ]
      )->toString();

      $form_state->setRedirect(
        'entity.feeds_feed.unlock',
        [
          'feeds_feed' => $id,
        ],
        [
          'query' => ['destination' => $return_url],
          'absolute' => TRUE,
        ]
      );
    }
    else {
      $form_state->setRedirect(
        'entity.feeds_feed.import_form',
        [
          'feeds_feed' => $id,
        ],
        [
          'query' => ['destination' => $return_url],
          'absolute' => TRUE,
        ]
      );
    }
  }

  /**
   * @param int $adjust
   *
   * @return array
   */
  public function fo_feeds_get_year_options($adjust = 1) {
    $years = array_combine(range(0, $adjust), range(0, $adjust));
    foreach ($years as &$y) {
      $y = (0 == $y ? 'Current' : abs($y))
        . ' year'
        . (abs($y) > 1 ? 's' : '');
    }
    return $years;
  }

}
