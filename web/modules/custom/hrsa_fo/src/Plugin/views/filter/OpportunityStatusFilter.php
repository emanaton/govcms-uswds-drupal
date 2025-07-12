<?php

/**
 * @file
 * Definition of Drupal\hrsa_fo\Plugin\views\filter\OpportunityStatusFilter.
 */

namespace Drupal\hrsa_fo\Plugin\views\filter;

use Drupal\views\Plugin\views\display\DisplayPluginBase;
use Drupal\views\Plugin\views\filter\BooleanOperator;
use Drupal\views\ViewExecutable;

/**
 * Filters by whether the funding opportunity supplemental deadline has passed.
 *
 * @ingroup views_filter_handlers
 *
 * @ViewsFilter("hrsa_fo_opportunity_status_filter")
 */
class OpportunityStatusFilter extends BooleanOperator {

  /**
   * {@inheritdoc}
   */
  public function init(ViewExecutable $view, DisplayPluginBase $display, array &$options = NULL) {
    parent::init($view, $display, $options);

    $this->value_value = $this->t('Opportunity Status');
  }

  public function query() {
    if (array_key_exists($this->value, $this->valueOptions)) {
      $field = $this->realField;
      $open = ('Open' == (string)($this->valueOptions[$this->value]));
      $operator = ($open ? '>' : '<');

      if ('search_api' == $this->query->definition['provider']) {
        $value = time();
        $this->query->addWhere(
          $this->options['group'],
          $field,
          $value,
          $operator
        );

        // If 'Awarded' is the selected option.
        if ('Awarded' == (string)($this->valueOptions[$this->value])) {
          $this->query->addWhere(
            $this->options['group'],
            'field_grant_award_link',
            NULL,
            'IS NOT NULL'
          );
        }
      }
      else {
        $this->ensureMyTable();
        $value = date('Y-m-d H:i:s');
        $or = $this->view->query->getConnection()->condition('OR');
        $or->condition(
          $field,
          $value,
          $operator
        );
        $this->query->addWhere(
          $this->options['group'],
          $or
        );
      }
    }
  }

  /**
   * {@inheritdoc}
   */
  public function getValueOptions() {
    $this->valueOptions = [
      1 => t('Open'),
      0 => t('Closed'),
      2 => t('Awarded'),
    ];
  }

}
