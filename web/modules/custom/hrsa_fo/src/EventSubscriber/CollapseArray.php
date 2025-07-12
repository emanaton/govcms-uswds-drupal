<?php

namespace Drupal\hrsa_fo\EventSubscriber;

use Drupal\feeds\Event\FeedsEvents;
use Drupal\feeds\Event\ParseEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Alters the parsed result for the feed type 'hrsa_fo'.
 *
 * Tried to do this with a custom tamper, but the system produced errors that
 * the eligibility field could not take multiple values (even though tamper
 * took it out of being an array).
 *
 * This file based on web/modules/contrib/feeds/tests/modules/feeds_test_alter_source/src/EventSubscriber/CsvFeed.php
 */
class CollapseArray implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    return [
      FeedsEvents::PARSE => [
        ['afterParse', FeedsEvents::AFTER],
      ],
    ];
  }

  public function afterParse(ParseEvent $event) {
    if ('hrsa_fo' != $event->getFeed()->getType()->id()) {
      return;
    }

    /** @var \Drupal\feeds\Feeds\Item\ItemInterface $item */
    foreach ($event->getParserResult() as $item) {
      $value = $item->get('eligibleapplicants_eligibleapplicant_additionalelibility');
      if (is_array($value)) {
        $value = implode(
          "\n\r<br>\n\r",
          array_filter($value)
        );
        $item->set('eligibleapplicants_eligibleapplicant_additionalelibility', $value);
      }
    }
  }

}
