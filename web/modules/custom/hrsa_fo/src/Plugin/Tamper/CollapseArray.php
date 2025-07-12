<?php

namespace Drupal\hrsa_fo\Plugin\Tamper;

use Drupal\Core\Form\FormStateInterface;
use Drupal\tamper\SourceDefinitionInterface;
use Drupal\tamper\TamperableItemInterface;
use Drupal\tamper\TamperBase;
use Drupal\feeds\Entity\FeedType;

/**
 * Plugin implementation for overriding field value.
 *
 * @Tamper(
 *   id = "collapse_array",
 *   label = @Translation("Collapse Array"),
 *   description = @Translation("If the content is an array, then remove blank entries and join the remaining elements with line breaks and &lt;BR&gt; tags."),
 *   category = "HRSA"
 * )
 */
class CollapseArray extends TamperBase {

  /**
   * {@inheritdoc}
   */
  public function tamper($data, TamperableItemInterface $item = NULL) {
//    $source = $item->getSource();
//    if (is_array($data)) {
//      $data = implode(
//        "\n\r<br>\n\r",
//        array_filter($data)
//      );
//    }
//    if (is_array($source['eligibleapplicants_eligibleapplicant_additionalelibility'])) {
//      $item->setSourceProperty('eligibleapplicants_eligibleapplicant_additionalelibility', $data);
//    }
    return $data;
  }

}
