<?php

namespace Drupal\uswds_hrsa_module\Form;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Render\Markup;
use Drupal\uswds_hrsa_module\HrsaTaxonomyUsage;
use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\feeds\Entity\Feed;

/**
 * Configure uswds_hrsa_module settings for this site.
 */
class TaxonomyUsageForm extends ConfigFormBase {

  /**
   * Config settings.
   *
   * @var string
   */
  const SETTINGS = 'uswds_hrsa_module.taxonomy_usage';

  /**
   * A HrsaTaxonomyUsage object.
   */
  protected $taxusage;

  /**
   * Constructs a \Drupal\system\ConfigFormBase object.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The factory for configuration objects.
   */
  public function __construct(ConfigFactoryInterface $config_factory) {
    $this->taxusage = \Drupal::service('uswds_hrsa_module.taxonomy_usage');
    parent::__construct($config_factory);
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'uswds_hrsa_module_taxonomy_usage';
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
    $values = $form_state->getValues();
    $input = $form_state->getUserInput();
    $checkbox = '<span style="font-size: 1.5em">&#x2611;</span> ';

    $form['fo_feeds_header'] = [
      '#type' => 'markup',
      '#markup' => '<div>' . t('Description, foo, bar.') .  '</div>',
    ];

    $type_options = $this->taxusage->getEntityTypes();

    // When entity_type is empty, the form hasn't been submitted yet.
    if (empty($form_state->getValue('entity_type'))) {
      $form['entity_type'] = [
        '#type' => 'checkboxes',
        '#title' => t('Entity Type'),
        '#options' => $type_options,
        '#default_value' => (($val = $config->get('entity_type')) ? $val : []),
        '#description' => t('Select the entity type(s) to generate a report for.'),
      ];
    }
    else {
      $entity_types = array_filter($form_state->getValue('entity_type'), 'is_string');
      // store the user's entity_type selection for continued use by the form.
      foreach ($entity_types as $i => $entity_type) {
        $form['entity_type[' . $i . ']'] = [
          '#type' => 'hidden',
          '#value' => $entity_type,
        ];
      }

      $form['_entity_type'] = [
        '#type' => 'markup',
        '#markup' => Markup::create(
          '<div>'
            . '<div><strong>' . t('Entity Type') . '</strong></div>'
            . '<div> ' . $checkbox . implode('</div><div>' . $checkbox, array_intersect_key($type_options, $entity_types)) . '</div>'
          . '</div>'
        ),
      ];
    }

    if (!empty($entity_types)) {
      $bundle_options = [];
      $bundles_selected = TRUE;
      foreach ($entity_types as $entity_type) {
        $bundle_key = 'bundle_' . $entity_type;
        if (empty($form_state->getValue($bundle_key))) {
          $bundles_selected = FALSE;
        }
        $bundle_options[$entity_type] = $this->taxusage->getBundles($entity_type);
      }

      if (!$bundles_selected) {
        foreach ($entity_types as $entity_type) {
          $bundle_key = 'bundle_' . $entity_type;
          $form[$bundle_key] = [
            '#type' => 'checkboxes',
            '#title' => t('@type Bundles', ['@type' => $type_options[$entity_type]]),
            '#options' => $bundle_options[$entity_type],
            '#default_value' => (($val = $config->get($bundle_key)) ? $val : []),
            '#description' => t('Select the @type entity type(s) to generate a report for.', ['@type' => $type_options[$entity_type]]),
          ];
        }
      }
      else {
        $bundle_types = [];

        foreach ($entity_types as $entity_type) {
          $bundle_key = 'bundle_' . $entity_type;
          $bundle_types[$entity_type] = array_filter($form_state->getValue($bundle_key), 'is_string');

          if (!empty($bundle_types[$entity_type])) {

            // store the user's bundle selection for continued use by the form.
            foreach ($bundle_types[$entity_type] as $i => $bundle_option) {
              $form[$bundle_key . '[' . $i . ']'] = [
                '#type' => 'hidden',
                '#value' => $bundle_option,
              ];
            }

            $form['_' . $bundle_key] = [
              '#type' => 'markup',
              '#markup' => Markup::create(
                '<div>'
                . '<div><strong>' . t('@type Bundles', ['@type' => $type_options[$entity_type]]) . '</strong></div>'
                . '<div> ' . $checkbox . implode('</div><div>' . $checkbox, array_intersect_key($bundle_options[$entity_type], $bundle_types[$entity_type])) . '</div>'
                . '</div>'
              ),
            ];
          }
        }
      }
    }

    if (!empty($bundle_types)) {
      $entityFieldManager = \Drupal::service('entity_field.manager');
      foreach ($bundle_types as $entity_type => $bundles) {
        foreach ($bundles as $bundle) {
          foreach ($entityFieldManager->getFieldDefinitions($entity_type, $bundle) as $field_name => $field) {
            if (
              !($field_instance = \Drupal::entityTypeManager()->getStorage('field_config')->load(implode('.', [$entity_type, $bundle, $field_name])))
              || 'entity_reference' != $field_instance->getType()
              || 'taxonomy_term' != $field_instance->getTargetEntityTypeId()
              || !($handler_settings = $field_instance->getSetting('handler_settings'))
              || empty($handler_settings['target_bundles'])
            ) {
              continue;
            }
            echo '';

          }
        }
      }
    }

    $form = parent::buildForm($form, $form_state);
    $form['actions']['submit']['#value'] = $this->t('Submit');
    return $form;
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

    $entity_types = (
      ($val = $form_state->getUserInput())
      && array_key_exists('entity_type', $val)
      && is_array($val['entity_type'])
        ? $val['entity_type']
        : []
    );
    $entity_types = array_filter($entity_types, 'is_string');
    $form_state->setValue('entity_type', $entity_types);
    $config->set('entity_type', $entity_types);
    foreach ($entity_types as $entity_type) {
      $bundle_key = 'bundle_' . $entity_type;

      $bundles = (
        ($val = $form_state->getUserInput())
        && array_key_exists($bundle_key, $val)
        && is_array($val[$bundle_key])
          ? $val[$bundle_key]
          : []
      );

      if ($bundles = array_filter($bundles, 'is_string')) {
        $config->set($bundle_key, $bundles);
        $form_state->setValue($bundle_key, $bundles);
      }
    }

    $config->save();

    $form_state->setRebuild();

    parent::submitForm($form, $form_state);
  }

}
