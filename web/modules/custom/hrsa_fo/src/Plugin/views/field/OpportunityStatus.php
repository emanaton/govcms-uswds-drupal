<?php

/**
 * @file
 * Definition of Drupal\hrsa_fo\Plugin\views\field\OpportunityStatus
 */

namespace Drupal\hrsa_fo\Plugin\views\field;

use Drupal\views\Plugin\views\display\DisplayPluginBase;
use Drupal\views\Plugin\views\field\Boolean;
use Drupal\views\ResultRow;
use Drupal\views\ViewExecutable;

/**
 * Provides Opportunity Status field handler.
 *
 * @ViewsField("hrsa_fo_opportunity_status_field")
 *
 * @DCG
 * The plugin needs to be assigned to a specific table column through
 * hook_views_data() or hook_views_data_alter().
 * For non-existent columns (i.e. computed fields) you need to override
 * self::query() method.
 */
class OpportunityStatus extends Boolean {

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['type'] = ['default' => 'open-closed'];
    return $options;
  }


  public function init(ViewExecutable $view, DisplayPluginBase $display, array &$options = NULL) {
    parent::init($view, $display, $options);

    $custom_formats = [
      'open-closed' => [t('Open'), $this->t('Closed'), t('Awarded')],
    ];

    $this->formats = array_merge($custom_formats, $this->formats);
  }

  /**
   * Removing the query action for this field.
   *
   * @{inheritdoc}
   */
  public function query() {
  }

  /**
   * {@inheritdoc}
   */
  public function getValue(ResultRow $values, $field = NULL) {
    $date = strtotime($values->_entity->{$this->realField}->value);
    $open_closed_awarded = $date > time(); // If this is true, the status is closed (1).
    if ($open_closed_awarded && !!$values->_entity->field_grant_award_link->value) {
      $open_closed_awarded++; // If this is true, the value becomes 2.
    }

    return $open_closed_awarded;
  }

  /**
   * {@inheritdoc}
   */
  public function clickSort($order) {
    $this->ensureMyTable();
    $params = $this->options['group_type'] != 'group' ? ['function' => $this->options['group_type']] : [];
    $field = $this->tableAlias . '.' . $this->realField . '_value';
    $this->query->addOrderBy(NULL, NULL, $order, $field, $params);
  }

}
