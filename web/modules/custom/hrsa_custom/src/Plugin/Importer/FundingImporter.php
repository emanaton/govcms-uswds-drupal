<?php

namespace Drupal\hrsa_custom\Plugin\Importer;

use Drupal\csv_importer\Plugin\ImporterBase;

/**
 * Class BlockImporter.
 *
 * @Importer(
 *   id = "funding_importer",
 *   entity_type = "node",
 *   label = @Translation("Funding Opportunity Nodes importer")
 * )
 */
class FundingImporter extends ImporterBase {

  public function add($content, &$context) {
    $existing_node = FALSE;

    // The parent add() will instantiate the sandbox with progress initialized
    // to 0, and will then increment it before running each loop. This works
    // because $content is a 1-based array.
    $i = (empty($context['sandbox']['progress']) ? 0 : $context['sandbox']['progress']) + 1;
    $c = &$content[$i];

    // Need to detect and replace Microcrap inserting special characters in the
    // data. Convert the string to UTF-8 and then replace the resulting encoding
    // for single quotes to and actual single quote.
    $description = iconv('UTF-8', 'ASCII//TRANSLIT', $c['Description']);
    $description = str_replace(
      [
        '^a',
      ],
      [
        "'",
      ],
      $description
    );

    // A bit of testing code to see what change has been made in the
    // description. Setting an xdebug code stop after this bit that checks for:
    //    $description !== $c['Description'] && $description[$str_pos] !== "'"
    // creates a handy way for checking for other characters that need replacing
    // besides single quotes. Of course, such substitutions would need to be
    // added to the str_replace array above.
//    $str_pos = strspn($description ^ $c['Description'], "\0");
//    if (strlen($c['Description']) !== $str_pos) {
//      $diff = sprintf(
//        'First difference between two strings at position %d: "%s" vs "%s"',
//        $str_pos,
//        $description[$str_pos],
//        $c['Description'][$str_pos]
//      );
//      echo '';
//    }

    // Find the existing node based on the funding opp number, and load the
    // node. The goal here is to set the meta description and nothing else.
    $node_properties = [
      'type' => 'funding_opportunity',
      'field_announcementno' => $c['Funding Opp Number'],
    ];

    if ($existing_node = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties($node_properties)) {
      $existing_node = current($existing_node);

      $metatag_manager = \Drupal::service('metatag.manager');
      $meta_tags = $metatag_manager->tagsFromEntityWithDefaults($existing_node);
      $meta_tags['description'] = $c['Description'];
      $existing_node->set('field_hrsa_meta_tags', serialize($meta_tags));
      $existing_node->save();
      // The incoming title has escaped HTML in it, but the title has to be set
      // in the incoming dataset because it's a required field on the node. To
      // get around this, set the incoming title to the title already on the node.
      $c['title'] = $existing_node->getTitle();
      $context['results']['updated'][] = $c['nid'] = $existing_node->id();
    }
    else {
      // There doesn't appear to be a way to tell the importer process to skip
      // a record, which is what we'd want in this case. For now, we're just
      // going to trust that no records are coming in that don't exist in the
      // dataset.
      $context['results']['skipped'][] = $c['Funding Opp Number'];
    }

    parent::add($content, $context);
  }
}
