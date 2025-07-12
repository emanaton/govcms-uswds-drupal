<?php

namespace Drupal\hrsa_fo\Plugin\search_api\processor;

use Drupal\search_api\Datasource\DatasourceInterface;
use Drupal\search_api\Item\ItemInterface;
use Drupal\search_api\Processor\ProcessorPluginBase;
use Drupal\search_api\Processor\ProcessorProperty;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * @SearchApiProcessor(
 *   id = "hrsa_opportunity_status",
 *   label = @Translation("Opportunity Status"),
 *   description = @Translation("Displays the Opportunity Status."),
 *   stages = {
 *     "add_properties" = 0,
 *   },
 *   locked = true,
 *   hidden = true,
 * )
 */

class OpportunityStatus extends ProcessorPluginBase {

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    /** @var static $processor */
    $processor = parent::create($container, $configuration, $plugin_id, $plugin_definition);

    return $processor;
  }

  /**
   * {@inheritdoc}
   */
  public function getPropertyDefinitions(DatasourceInterface $datasource = NULL) {
    $properties = [];

    if (!$datasource) {
      $definition = [
        'label' => $this->t('Opportunity Status'),
        'description' => $this->t('The status of a Funding Opportunity'),
        'type' => 'string',
        'is_list' => FALSE,
        'processor_id' => $this->getPluginId(),
      ];
      $properties['search_api_opportunity_status'] = new ProcessorProperty($definition);
    }

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function addFieldValues(ItemInterface $item) {
    $opportunity_status ='Undefined';
    if (
      'entity:node' == $item->getDatasourceId()
      && ($node = $item->getOriginalObject()->getValue())
      && 'funding_opportunity' == $node->bundle()
      && $node->hasField('field_supplementaldeadline')
      && !$node->get('field_supplementaldeadline')->isEmpty()
      && !empty($node->field_supplementaldeadline->date)
      && is_object($node->field_supplementaldeadline->date)
      && !!($date = $node->field_supplementaldeadline->date->getTimestamp())
    ) {
      $opportunity_status = time() > $date ? 'Closed' : 'Open';
    }

    $fields = $this
      ->getFieldsHelper()
      ->filterForPropertyPath(
        $item->getFields(),
        NULL,
        'search_api_opportunity_status'
      );

    foreach ($fields as $field) {
      $field->addValue($opportunity_status);
    }
  }

}
