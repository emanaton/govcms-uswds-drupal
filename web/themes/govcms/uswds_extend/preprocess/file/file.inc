<?php

use Drupal\Component\Utility\Bytes;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 *
 * Implements hook_preprocess_file_link().
 *
 * Prepares variables for file link templates.
 *
 * Default template: file-link.html.twig.
 *
 * @param array $variables
 *   An associative array containing:
 *   - file: A File entity to which the link will be created.
 *   - icon_directory: (optional) A path to a directory of icons to be used for
 *     files. Defaults to the value of the "icon.directory" variable.
 *   - description: A description to be displayed instead of the filename.
 *   - attributes: An associative array of attributes to be placed in the a tag.
 *
 */
function uswds_extend_preprocess_file_link(&$variables) {

  $file = $variables['file'];
  $mime_type = $file->getMimeType();

  // Modified the Drupal format_size function (renamed formatIntegerSize) to round the size to the nearest integer
  $variables['file_size'] = formatIntegerSize($file->getSize());

  // Get the file type part of the mime type and add it to the tempalte varibles so we can display
  $file_type = explode("/",$mime_type);
  $variables['file_type'] = strtoupper($file_type[1]);

}

/**
   * Detemine Byte size label and return string.  Based on Drupal's formatSize function, but rounding with no decimals.
   *
   * {@inheritdoc}.
   *
   * @param int $size
   *   A size in bytes.
   * @param string $langcode
   *   Optional language code to translate to a language other than what is used to display the page.
   *
   * @return string
   *   A translated string representation of the size.
   *
   * @see https://api.drupal.org/api/drupal/core%21includes%21common.inc/function/format_size/8.2.x
   */
function formatIntegerSize($size, $langcode = NULL) {

    if ($size < Bytes::KILOBYTE) {
        return \Drupal::translation()
        ->formatPlural($size, '1 byte', '@count bytes', [], [
            'langcode' => $langcode,
        ]);
    }
    else {
        $size = $size / Bytes::KILOBYTE;

        // Convert bytes to kilobytes.
        $units = [
        'KB',
        'MB',
        'GB',
        'TB',
        'PB',
        'EB',
        'ZB',
        'YB',
        ];
        foreach ($units as $unit) {
        if (round($size, 2) >= Bytes::KILOBYTE) {
            $size = $size / Bytes::KILOBYTE;
        }
        else {
            break;
        }
        }
        $args = [
        '@size' => round($size, 0),
        ];
        $options = [
        'langcode' => $langcode,
        ];
        switch ($unit) {
        case 'KB':
            return new TranslatableMarkup('@size KB', $args, $options);

        case 'MB':
            return new TranslatableMarkup('@size MB', $args, $options);

        case 'GB':
            return new TranslatableMarkup('@size GB', $args, $options);

        case 'TB':
            return new TranslatableMarkup('@size TB', $args, $options);

        case 'PB':
            return new TranslatableMarkup('@size PB', $args, $options);

        case 'EB':
            return new TranslatableMarkup('@size EB', $args, $options);

        case 'ZB':
            return new TranslatableMarkup('@size ZB', $args, $options);

        case 'YB':
            return new TranslatableMarkup('@size YB', $args, $options);
        }
    }
}
