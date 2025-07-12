<?php

namespace Drupal\hrsa_custom\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the PodcastDuration constraint.
 */
class IdFieldConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate($items, Constraint $constraint) {
    // This is a single-item field so we only need to validate the first item
    $item = $items->first();

    // Check that the value only has letters, number, dashes, and underscores.
    if (
      !!$item
      && !preg_match('/^[A-Za-z0-9_-]*$/', $item->value)
    ) {
      $this->context->addViolation($constraint->incorrectIdFormat);
    }
  }
}
