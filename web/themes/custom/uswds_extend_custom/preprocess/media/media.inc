<?php

use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\file\FileInterface;
use Drupal\media\MediaInterface;

/**
 * Implements hook_preprocess_HOOK().
 *
 * HOOK: 'media_entity_download_link'.
 *
 * Provides the filetype and the formatted filesize for the media entity download link.
 */
function uswds_extend_custom_preprocess_media_entity_download_link(array &$variables): void {
  if (!empty($media = $variables['media_entity']) && $media instanceof MediaInterface) {
    $file_field = $media->getSource()->getSourceFieldDefinition($media->get('bundle')->entity);
    if ($file_field && $media->hasField($file_field->getName()) && $media->get($file_field->getName())->entity instanceof FileInterface) {
      $file_entity = $media->get($file_field->getName())->entity;

      // Update download link text based on the type of media
      if ($media->bundle() === 'archive') {
        $variables['link']['#title'] = $media->getName();
      } elseif ($media->bundle() === 'uswds_extend_images') {
        $variables['link']['#title'] = t('Image');
      } elseif ($media->bundle() === 'svg') {
        $variables['link']['#title'] = t('Vector');
      }

      /**
       * Add human-readable file size and mimetype to variable array for output
       */
      $variables['filesize'] = ByteSizeMarkup::create($file_entity->getSize(), null, null, 0);
      $variables['filetype'] = strtoupper(pathinfo($file_entity->getFilename(), PATHINFO_EXTENSION));
    }
  }
}
