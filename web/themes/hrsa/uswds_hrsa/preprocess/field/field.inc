<?php

/**
 * Implements hook_preprocess_field().
 */

function uswds_hrsa_preprocess_field(&$variables) {

  // Datetime field multilinguage formatting is not well supported in the
  // current version, so this code circumvents the UI issues by overwriting the
  // date field value for Date Last Reviewed using custom code to generate the
  // needed format.
  if (
    in_array($variables['field_name'], [
      'field_hrsa_date_last_reviewed',
      'field_last_reviewed', // because BSC is different =o/
    ])
    && !empty($variables['element'][0]['#attributes']['datetime'])
    && !empty($variables['element'][0]['#text'])
  ) {
    switch ($variables['element']['#language']) {
      case 'es':
        $pattern = "LLLL 'de' YYYY";
        break;
    }

    if (!empty($pattern)) {
      $variables['items'][0]['content']['#text'] =
      datefmt_format(
        datefmt_create(
          $variables['element']['#language'],
          pattern: $pattern
        ),
        strtotime($variables['element'][0]['#attributes']['datetime'])
      );
    }
  }
}
