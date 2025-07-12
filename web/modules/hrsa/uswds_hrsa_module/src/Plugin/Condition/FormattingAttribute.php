<?php

namespace Drupal\uswds_hrsa_module\Plugin\Condition;

use Drupal\Core\Condition\ConditionPluginBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Formatting Attribute' condition.
 *
 * @Condition(
 *   id = "formatting_attribute",
 *   label = @Translation("Formatting Attribute"),
 * )
 */
class FormattingAttribute extends ConditionPluginBase implements ContainerFactoryPluginInterface {

  const TAXONOMY_ID = 'hrsa_formatting_attributes';

  /**
   * Array of possible values.
   *
   * @var array
   */
  protected $formatterValues = [];

  /**
   * Constructs a Formatting Attribute condition plugin.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param array $plugin_definition
   *   The plugin implementation definition.
   */
  public function __construct(array $configuration, $plugin_id, array $plugin_definition) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);

    // Store the terms in use as an array up front so this process only needs to
    // be done once.
    $terms = \Drupal::service('entity_type.manager')->getStorage('taxonomy_term')->loadByProperties(['vid' => self::TAXONOMY_ID]);
    foreach($terms as $key => $value) {
      $this->formatterValues[$terms[$key]->tid->value] = $terms[$key]->name->value;
    }
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return ['formatting_attributes' => []] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {

    if (empty($this->formatterValues)) {
      $form['no_formatting_attributes'] = [
        '#markup' => '<p>No formatting options have yet been added to the "HRSA Formatting Attributes" taxonomy.</p>'
      ];
    }
    else {
      $form['formatting_attributes'] = [
        '#type' => 'checkboxes',
        '#title' => $this->t('Formatting Attributes'),
        // Set the array to use the text values from the taxonomy rather than the TIDs; using the TIDs is problematic
        // when switching between environments, so using the taxonomy name provides a means of being agnostic about IDs
        // between dev, stage, and prod.
        '#options' => array_combine($this->formatterValues, $this->formatterValues),
        '#default_value' => $this->configuration['formatting_attributes'],
        '#description' => $this->t("Select which formatter should effect the pages this block appears on."),
      ];
    }

    return parent::buildConfigurationForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    $this->configuration['formatting_attributes'] = $form_state->getValue('formatting_attributes');
    parent::submitConfigurationForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function summary() {
    if (empty($this->configuration['formatting_attributes'])) {
      return $this->t('No formats specified');
    }

    $formats = array_intersect_key(array_flip($this->formatterValues), $this->configuration['formatting_attributes']);
    if (!empty($this->configuration['negate'])) {
      return $this->t('Do not return true on the following formats: @formats', ['@formats' => $formats]);
    }

    return $this->t('Return true on the following formats: @formats', ['@formats' => $formats]);
  }

  /**
   * {@inheritdoc}
   */
  public function evaluate() {
    // Get the formatting attributes that are set for this block
    $formatting_attributes = array_filter($this->configuration['formatting_attributes']);

    if (
      // Only evaluate if the current node has a populated formatting field...
      ($node = \Drupal::routeMatch()->getParameter('node'))
      && $node->hasField('field_hrsa_formatting_attributes')
      && ($values = $node->get('field_hrsa_formatting_attributes')->getValue())
      && !empty($values)
      && !empty($values[0]['target_id'])
      // ...and if the current block has format restrictions set for it.
      && !!$formatting_attributes
    ) {
      // Check if the taxonomy name is stored as a formatting restrition and
      // return it; see comment in buildConfigurationForm() for more info.
      return in_array($this->formatterValues[$values[0]['target_id']], $formatting_attributes);
    }

    // If the page doesn't have formatting set for it, but the block is
    // restricted to specific pages, then don't display this block.
    return empty($formatting_attributes);
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    $contexts = parent::getCacheContexts();
    $contexts[] = 'route';
    return $contexts;
  }

}
