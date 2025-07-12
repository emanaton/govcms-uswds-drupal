<?php

namespace Drupal\hrsa_custom\Plugin\Importer;

use Drupal\csv_importer\Plugin\ImporterBase;

/**
 * Class BlockImporter.
 *
 * @Importer(
 *   id = "audit_importer",
 *   entity_type = "node",
 *   label = @Translation("Audit Nodes importer")
 * )
 */
class AuditImporter extends ImporterBase {

  public function add($content, &$context) {
    $existing_node = FALSE;

    // The parent add() will instantiate the sandbox with progress initialized
    // to 0, and will then increment it before running each loop. This works
    // because $content is a 1-based array.
    $i = (empty($context['sandbox']['progress']) ? 0 : $context['sandbox']['progress']) + 1;
    $c = &$content[$i];

    // The audit type might be passed in with title case, but lower case is
    // required for storage.
    $c['field_opa_audit_type'] = strtolower($c['field_opa_audit_type']);

    // look up the State term nid. If the value passed in is two characters
    // long, then assume it's a USPS abbreviation and look up the term using
    // that field. Otherwise, assume that full state name is passed in and look
    // up based on that. Store the tid in the state field for processing in
    // saving the node.
    $term_properties = [
      'vid' => 'us_map_states',
    ];
    if (2 == strlen($c['field_opa_audit_state'])) {
      $term_properties['field_usps_code'] = strtoupper($c['field_opa_audit_state']);
    }
    else {
      $term_properties['name'] = ucwords(strtolower($c['field_opa_audit_state']));
    }
    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties($term_properties);
    if ($term = reset($terms)) {
      $c['field_opa_audit_state'] = $term->id();

      // If a state term is found, then look up any node with the same
      // state / year / name, and set this record to update rather than to add
      // (i.e. by adding the 'nid' property to the dataset).
      $node_properties = [
        'type' => 'opa_audit_datum',
        'field_opa_audit_state' => $c['field_opa_audit_state'],
        'field_opa_audit_fiscal_year' => $c['field_opa_audit_fiscal_year'],
        'field_opa_audit_entity' => $c['field_opa_audit_entity'],
      ];
      if ($existing_node = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties($node_properties)) {
        $existing_node = current($existing_node);
        $c['nid'] = $existing_node->id();
      }
    }

    // The code field is multi value, and comes in pipe delimited, so expand it
    // to its individual entries.
    $c['field_opa_audit_code'] = explode('|', $c['field_opa_audit_code']);

    parent::add($content, $context);
  }

}
