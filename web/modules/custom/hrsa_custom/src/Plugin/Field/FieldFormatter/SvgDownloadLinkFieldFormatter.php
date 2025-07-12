<?php

namespace Drupal\hrsa_custom\Plugin\Field\FieldFormatter;

use Drupal\media_entity_download\Plugin\Field\FieldFormatter\DownloadLinkFieldFormatter;


/**
 * Extends 'media_entity_download_download_link' formatter to svg_image_field field type.
 *
 * @FieldFormatter(
 *   id = "hrsa_custom_svg_download_link",
 *   label = @Translation("Download link"),
 *   field_types = {
 *     "svg_image_field",
 *   }
 * )
 */
class SvgDownloadLinkFieldFormatter extends DownloadLinkFieldFormatter {
}
