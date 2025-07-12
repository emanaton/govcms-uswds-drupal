<?php

namespace Drupal\hrsa_custom\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;

/**
* Checks that the submitted duration is of the format HH:MM:SS
*
* @Constraint(
*   id = "IdFieldConstraint",
*   label = @Translation("ID Field Constraint", context = "Validation"),
* )
*/
class IdFieldConstraint extends Constraint {

public $incorrectIdFormat = 'The ID field must be either blank, or have only letter, number, dashes, and underscores.';
}
