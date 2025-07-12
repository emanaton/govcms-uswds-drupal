<?php

namespace Drupal\hrsa_fo\Plugin\Tamper;

use Drupal\Core\Form\FormStateInterface;
use Drupal\tamper\SourceDefinitionInterface;
use Drupal\tamper\TamperableItemInterface;
use Drupal\hrsa_fo\HrsaTamperBase;
use Drupal\feeds\Entity\FeedType;

/**
 * Plugin implementation for overriding field value.
 *
 * @Tamper(
 *   id = "field_override",
 *   label = @Translation("Field Override"),
 *   description = @Translation("Allows fields on the node to retain their value when their associated feed is re-imported."),
 *   category = "HRSA"
 * )
 */
class FieldOverride extends HrsaTamperBase {

  /**
   * The feed type.
   *
   * @var \Drupal\feeds\Entity\FeedType
   */
  protected $feedType;

  public function __construct(array $configuration, $plugin_id, $plugin_definition, SourceDefinitionInterface $source_definition) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $source_definition);
    $this->feedType = FeedType::load($this->pluginDefinition['provider']);
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {

    $source = $this->getRealFieldName($form_state);

    if (!!$source) {
      $form['notice'] = [
        '#type' => 'markup',
        '#markup' =>
          '<div>'
          . t(
            '<strong>Note:</strong> for this plugin to take effect, the content type must include a checkbox field named "@fieldname".',
            [
              '@fieldname' => $source . '_c',
            ]
          )
          . '</div>',
      ];
    }
    else {
      $form['notice'] = [
        '#type' => 'markup',
        '#markup' =>
          '<div>'
          . t(
            '<strong>NOTICE:</strong> SOMETHING WENT WRONG - COULD NOT FIND MATCHING FIELD NAME!'
          )
          . '</div>',
      ];
    }

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function tamper($data, TamperableItemInterface $item = NULL) {
    $field_machine_name = $this->getRealFieldName($this->getSetting('source'));
    $override_field_machine_name = $field_machine_name . '_c';

    // Lookup existing FO node
    $source = $item->getSource();
    $nodes = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->loadByProperties([
        'field_fundingcycle_id' => $source['_id'],
      ]);

    if (
      // fetch the node from the returned nodes collection
      !!($node = reset($nodes))
      // ensure that this node has a matching override field
      && $node->hasField($override_field_machine_name)
      // and check that the override field is checked.
      && !!$node->$override_field_machine_name->value
    ) {
      $type = $node->$field_machine_name->getFieldDefinition()->getType();
      if (!!($values = $node->get($field_machine_name)->getValue())) {
        foreach ($values as &$value) {
          switch ($type) {
            case 'link':
              $value = $value['uri'];
              break;
            default:
              $value = $value['value'];
              break;
          }
        }
        if (1 == count($values)) {
          $data = array_pop($values);
        }
        else {
          $data = $values;
        }
      }
      else {
        $data = '';
      }
    }

    return $data;
  }


}
