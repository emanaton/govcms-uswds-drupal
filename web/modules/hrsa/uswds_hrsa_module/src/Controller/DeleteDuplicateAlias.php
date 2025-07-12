<?php

namespace Drupal\uswds_hrsa_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;

/**
 * Controller for alias deletions.
 *
 * @internal
 */
class DeleteDuplicateAlias extends ControllerBase implements ContainerInjectionInterface {

  /**
   * Delete duplicate aliases.
   *
   * @return \Symfony\Component\HttpFoundation\RedirectResponse
   * @throws \Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException
   * @throws \Drupal\Component\Plugin\Exception\PluginNotFoundException
   */
  public function delete($run_as_cron = FALSE) {
    $deleted = [];
    $delcount = [];
    $path_alias_storage = \Drupal::entityTypeManager()->getStorage('path_alias');
    $connection = \Drupal::database();

    // Find all aliases which have duplicates. This query is used twice; once to
    // clean up all the Aliases with matching path and alias values, and once to
    // clean up all the ones with matching alias and differing paths.
    $duplicate_query = $connection->select('path_alias', 'pa');
    $duplicate_query->addField('pa', 'alias');
    $duplicate_query->addExpression('COUNT(alias)', 'alias_count');
    $duplicate_query->groupBy('alias');
    $duplicate_query->having('alias_count > 1');
    $duplicate_aliases = $duplicate_query->execute();


    $type = 'both';
    $deleted[$type] = [];
    $delcount[$type] = 0;
    while($dup_alias = $duplicate_aliases->fetchAssoc()) {
      // Find all aliases which have the same alias and path...
      $query = $connection->select('path_alias', 'pa');
      $query->addField('pa', 'path');
      $query->addField('pa', 'alias');
      $query->condition('alias', $dup_alias['alias']);
      $query->addExpression('COUNT(path)', 'path_count');
      $query->groupBy('alias');
      $query->groupBy('path');
      $query->having('path_count > 1');
      $dup_paths = $query->execute();
      while($dup_path = $dup_paths->fetchAssoc()) {
        // ... delete all the but the first alias with duplicate alias and path.
        $alias_objects = $path_alias_storage->loadByProperties([
          'path' => $dup_path['path'],
          'alias' => $dup_path['alias'],
        ]);

        $this->deleteAllButFirst($alias_objects, $type, $deleted, $delcount);
      }
    }

    // Find all aliases which have the same alias but different paths; aliases
    // with same paths have already been dealt with, so none such should be
    // present in the dataset presently.
    $duplicate_aliases = $duplicate_query->execute();

    $type = 'alias';
    $deleted[$type] = [];
    $delcount[$type] = 0;
    while($dup_alias = $duplicate_aliases->fetchAssoc()) {
      $alias_objects = $path_alias_storage->loadByProperties([
        'alias' => $dup_alias['alias'],
      ]);

      usort($alias_objects, function($a, $b) {
        if ($a->getPath() < $b->getPath()) {return 1;};
        if ($a->getPath() > $b->getPath()) {return -1;};
        return 0;
      });

      $this->deleteAllButFirst($alias_objects, $type, $deleted, $delcount);
    }

    // Provide a meaningful message about what deletions were done.
    $message = [];
    $max_items_to_show = 4;
    foreach ($deleted as $type => $delete) {
      $count = count($delete);
      if (0 == $count) {
        continue;
      }

      $_message =
        'Deleted ' . $delcount[$type] . ' Alias' . (1 < $count ? 'es' : '')
        . ' where ' . $count . ' of the alias '
        . ('both' == $type ? 'and path were' : 'was')
        . ' identical';

      $list = [];
      if ($max_items_to_show >= $count) {
        foreach ($delete as $id => $del) {
          $_delcount = count($del);

          $list[] =
            (1 == $_delcount ? 'an' : $_delcount)
            . ' alias of "' . $del[0]['alias'] . '"'
            . (
            'both' == $type
            || 1 == $_delcount
              ? 'and a path of "' . $del[0]['path'] . '".'
              : '.'
            );
        }
      }

      if (1 == $count) {
        $_message .= '; ' . $list[0];
      }
      elseif ($max_items_to_show >= $count) {
        $renderer = \Drupal::service('renderer');
        $list = [
          '#theme' => 'item_list',
          '#items' => $list,
        ];
        $_message .= ':' . $renderer->render($list);
      }
      else {
        $_message .= '.';
      }

      $message[] = $_message;
    }

    $message = '<p>' . implode('</p><p>', $message) . '</p>';

    \Drupal::messenger()->addStatus(t($message));

    return $this->redirect('entity.path_alias.collection');
  }

  /**
   * Delete all entries in the $alias_objects array but the first one.
   *
   * @param array $alias_objects
   *        collection of Drupal\path_alias\Entity\PathAlias objects to delete.
   * @param string $type
   *        either 'both' (for both 'path' and 'alias' match) or 'alias'
   * @param array $log
   *        array to add log entries to about the deletions
   * @param array $delcount
   *        count var to increment for each deletion
   *
   * @return void
   */
  public function deleteAllButFirst(array $alias_objects, string $type, array &$log = [], array &$delcount = []): void {
    $first = TRUE;
    $paths = [];
    foreach ($alias_objects as $id => $alias_object) {
      $paths[$alias_object->getPath()][$alias_object->langcode->getValue()[0]['value']] = $id;
    }

    $_filter = array_map('count', $paths);
    $_filter_gt = array_filter($_filter, function($v, $k) {return 1 < $v;}, ARRAY_FILTER_USE_BOTH);
    $_filter_1 = array_filter($_filter, function($v, $k) {return 2 > $v;}, ARRAY_FILTER_USE_BOTH);

    // If there's only one path effected, and if that one path has both languages in it, then skip this.
    if (
      1 == count($paths)
      && count($_filter_gt) == 1
    ) {
      return;
    }

    foreach ($alias_objects as $alias_object) {
      // Skip/preserve the first repeated alias
      if ($first) {
        $first = FALSE;
        continue;
      }

      // Create key to group together deletions by their associated values
      $key = $alias_object->getAlias() . ('both' == $type ? '_' . $alias_object->getPath() : '');

      $log[$type][$key][] = [
        'alias' => $alias_object->getAlias(),
        'path' => $alias_object->getPath(),
      ];
      $alias_object->delete();
      $delcount[$type]++;
    }
  }

  /**
   * Run delete process as a cron job once per day.
   *
   * @return void
   * @throws \Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException
   * @throws \Drupal\Component\Plugin\Exception\PluginNotFoundException
   */
  public function cron() {
    $now = \Drupal::time()->getRequestTime();
    if ($this->shouldRun($now)) {
      $this->delete();
      $this->state()->set('uswds_hrsa_module.last_alias_delete_cron', $now);
    }
  }

  /**
   * Determine if this controller's cron job should run right now.
   *
   * @param $now
   *
   * @return bool
   */
  public function shouldRun($now) {
    // If we ever need to change scheduled time or timezone, then consider
    // sticking them in an admin config page for this module.
    $scheduled = '07:30';
    $timezone = new \DateTimeZone('America/New_York');

    $timestamp_last = $this->state()->get('uswds_hrsa_module.last_alias_delete_cron') ?? 0;
    $last = \DateTime::createFromFormat('U', $timestamp_last)
      ->setTimezone($timezone);
    $next = clone $last;

    $next->setTime(...explode(':', $scheduled));

    // If the cron ran on the same calendar day it should have, add one day.
    if ($next->getTimestamp() <= $last->getTimestamp()) {
      $next->modify('+1 day');
    }

    return $next->getTimestamp() <= $now;
  }
}
