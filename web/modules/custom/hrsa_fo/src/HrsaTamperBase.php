<?php

namespace Drupal\hrsa_fo;

use Drupal\tamper\TamperBase;


/**
 * Provides a base class to tamper data from.
 */
abstract class HrsaTamperBase extends TamperBase {


  public function getRealFieldName($form_state) {
    $mappings = $this->feedType->getMappings();

    if (is_string($form_state)) {
      $source = $form_state;
    }
    else {
      if (!!($configuration = $this->getConfiguration())) {
        $source = $configuration['source'];
      }
      else {
        $parentFormBuildArgs = $form_state->getCompleteFormState()
          ->getBuildInfo()['args'];
        $source = $parentFormBuildArgs[1];
      }
    }

    foreach ($mappings as $mapping) {
      if (
        'field_' . $source == $mapping['target']
        || in_array($source, $mapping['map'])
      ) {
        return $mapping['target'];
      }
    }

    return FALSE;
  }
}
