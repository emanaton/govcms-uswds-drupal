<?php

/**
 * @file
 * Preprocess function for paragraphs.
 */

use Drupal\Component\Serialization\Json;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\file\Entity\File;
use Drupal\Core\Render\Markup;
use Drupal\Core\Template\Attribute;

/**
 * Implements hook_preprocess_paragraph().
 */
function uswds_hrsa_preprocess_paragraph(&$variables) {
  $paragraph = Paragraph::load($variables['paragraph']->id->value);
  $paragraph = \Drupal::service('entity.repository')->getTranslationFromContext($paragraph);

  switch ($paragraph->getType()) {
    case 'hrsa_callout_key_info':
      // Get the icon URL and add it to the variables array for use in the twig
      if (
        ($taxonomy_term = $variables["content"]["field_icon"][0]["#entity"])
        && ($icon_url = $taxonomy_term->field_icon->getValue())
        && ($icon_url = File::load($icon_url[0]['target_id']))
        && ($icon_url = $icon_url->createFileUrl())
      ) {
        $variables["icon_url"] = $icon_url;
      }

      // Get the icon alt text and add it to the variables array for use in the twig
      if (
        ($taxonomy_term = $variables["content"]["field_icon"][0]["#entity"])
        && ($icon_alt_text = $taxonomy_term->field_icon->alt)
      ) {
        $variables["icon_alt_text"] = $icon_alt_text;
      }

      break;

    case 'hrsa_uswds_alert':
      $paragraph = $variables['paragraph'];
      $variables['attributes']['class'][] = 'usa-alert';
      $variables['attributes']['class'][] = 'field';
      $options = $paragraph->field_uswds_alert_options->getValue();
      foreach ($options as $option) {
        $variables['attributes']['class'][] = 'usa-alert--' . $option['value'];
      }
      $variables['attributes']['class'][] = 'usa-alert--' . $paragraph->field_uswds_alert_type->value;

      break;

    case 'hrsa_accordion':
      if (!array_key_exists('classes', $variables)) {
        $variables['classes'] = [];
      }
      // these classes used to be added automatically, but stopped for some
      // reason, so adding them back in for the sake of theming.
      $variables['classes'] = array_merge($variables['classes'], [
        'paragraph',
        'paragraph--type--hrsa-accordion',
      ]);
      break;

    case 'hrsa_accordion_item':
      $variables['accordion_id'] = (
      !!($set_id = $paragraph->get('field_hrsa_accordion_id')->value)
        ? $set_id
        : 'accordion-' . $variables['paragraph']->id->value
      );
      break;

    case 'hrsa_hero':
      $variables['formatted'] = 'plain_text' != (
        !empty($paragraph->field_hrsa_callout_content)
        && !empty($paragraph->field_hrsa_callout_content->format)
          ? $paragraph->field_hrsa_callout_content->format
          : 'plain_text'
        );

      $variables['hrsa_hero_wide'] = (
        !!($wide_hero = $paragraph->field_hrsa_wide_hero)
        && !!$wide_hero->value
      );

      $variables['hrsa_background_clip'] = (
      !!($background_clip = $paragraph->field_background_clip)
        && !!$background_clip->value
      );

      $variables['hrsa_limit_lines'] = (
        $paragraph->field_hrsa_limit_lines
        && !!($paragraph->field_hrsa_limit_lines->getValue())
          ? $paragraph->field_hrsa_limit_lines->value
          : 0
      );

      $variables['hrsa_limit_lines_label_exp'] = (
        !!$variables['hrsa_limit_lines']
        && $paragraph->field_hrsa_limit_lines_label_exp
        && !!($paragraph->field_hrsa_limit_lines_label_exp->getValue())
          ? $paragraph->field_hrsa_limit_lines_label_exp->value
          : ''
      );

      $variables['hrsa_limit_lines_label_con'] = (
        !!$variables['hrsa_limit_lines']
        && $paragraph->field_hrsa_limit_lines_label_con
        && !!($paragraph->field_hrsa_limit_lines_label_con->getValue())
          ? $paragraph->field_hrsa_limit_lines_label_con->value
          : ''
      );

      break;

    case 'hrsa_image_map':
      $variables['#attached']['library'][] = 'uswds_hrsa/hrsa_image_map';

      // Generate javascript DrupalSettings object to run popup and accorion
      // portions of the map.
      $IDs = [];
      $file_storage = \Drupal::entityTypeManager()->getStorage('file');
      foreach ($paragraph->field_hrsa_image_map_elements->getValue() as $element) {
        $e = \Drupal\paragraphs\Entity\Paragraph::load( $element['target_id'] );
        $id = $e->field_hrsa_image_map_id->getValue();
        $popup = $e->field_hrsa_image_map_popup->getValue();
        $title = $e->field_hrsa_image_map_popup_title->getValue();
        $IDs[$id[0]['value']] = [
          'id' => $id[0]['value'],
          'icon' => '',
          'title' => $title[0]['value'],
          'popup' => $popup[0]['value'],
        ];
        if (
          ($icon = $e->field_hrsa_image_map_icon->getValue())
          && !empty($icon[0]["target_id"])
          && ($file = $file_storage->load($icon[0]["target_id"]))
        ) {
          $IDs[$id[0]['value']]['icon'] = file_get_contents($file->getFileUri());
        }
      }

      $variables['#attached']['drupalSettings']['uswds_hrsa']['image_map'][$paragraph->id()] = $IDs;

      // Preload the SVG content and load the background image into it (if a
      // background image is provided).
      $svg = '';
      if (
        ($svg_file = $paragraph->field_hrsa_image_map_svg->getValue())
        && ($svg_file = File::load($svg_file[0]['target_id']))
        && ($svg_file = file_get_contents($svg_file->getFileUri()))
      ) {
        $svg = $svg_file;

        if (
          ($background_file = $paragraph->field_hrsa_image_map_background->getValue())
          && ($background_file = File::load($background_file[0]['target_id'])->createFileUrl())
        ) {
          $dom = new \DOMDocument();
          // Using @ here to avoid error reporting on anything unexpected that
          // comes up.
          // The flags here prevent adding <htm>, <body>, etc., markup to the
          // SVG.
          @$dom->loadHTML(
            $svg_file,
            LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED
          );
          $img = $dom
            ->getElementById('Background')
            ->getElementsByTagName('image')
            ->item(0);
          if ($img->hasAttribute('xlink:href')) {
            $img->setAttribute('xlink:href', $background_file);
          }
          // This method of saving prevents the addition of an <xml> tag being
          // prepended to the output.
          $svg = $dom->saveXML($dom->documentElement);
        }
      }

      // Store values useful to twig
      $variables['map_id'] = $paragraph->id();
      $variables['map_elements'] = $IDs;
      $variables['svg'] = $svg;
      break;

    case 'hrsa_uswds_alert':
      $variables['attributes']['class'][] = 'usa-alert';
      $variables['attributes']['class'][] = 'field';
      $options = $paragraph->field_uswds_alert_options->getValue();
      foreach ($options as $option) {
        $variables['attributes']['class'][] = 'usa-alert--' . $option['value'];
      }
      $variables['attributes']['class'][] = 'usa-alert--' . $paragraph->field_uswds_alert_type->value;
      break;

    case 'file_to_table':
      try {
        if (
          !!($file_entity = $paragraph->get('field_data_file')->entity)
          && !!($file_path = $file_entity->getFileUri())
          && !!($json_data = file_get_contents($file_path))
          && !!($parsed_data = Json::decode($json_data))
        ) {
          $variables['json_data'] = $parsed_data;
          $variables['json_headers'] = array_keys($parsed_data[0]);
          if (
            $paragraph->hasField('field_table_options')
            && !!($options = $paragraph->get('field_table_options')->getValue())
          ) {
            // Set the options from this paragraph as boolean variables in the
            // local scope as well as in the $variables array
            array_walk($options, function(&$v){$v = $v['value'];});
            foreach ([
              'alpha_group_headers',
              'alpha_jumplinks',
            ] as $value) {
              $$value = in_array($value, $options);
              $variables[$value] = $$value;
            }

            $variables['table_column_count'] = count($variables['json_headers']);

            if ($alpha_group_headers || $alpha_jumplinks) {
              $variables['json_first_header'] = $variables['json_headers'][0];
              $jumplinks = [];
              $previoius_letter = '';
              foreach ($variables['json_data'] as &$data) {
                $letter = strtoupper(substr($data[$variables['json_first_header']], 0, 1));
                // Cast any non-alpha value as "num", which will be converted to a "#" in the twig when displayed
                if (!preg_match('/^[A-Z]$/', $letter)) {
                  $letter = 'num';
                }
                if ($previoius_letter != $letter) {
                  $data['_group_header'] = $letter;
                }

                // For kicks, this keeps track of the number of records under
                // each letter. This might be used later if we decide to combine
                // small consecutive groups.
                if (array_key_exists($letter, $jumplinks)) {
                  $jumplinks[$letter] += 1;
                }
                else {
                  $jumplinks[$letter] = 1;
                }
                $previoius_letter = $letter;
              }
              $variables['jumplink_targets'] = array_keys($jumplinks);
            }
          }
        }
        else {
          $error = t(
            'The File to Data paragraph (@id) could not process @file.',
            [
              '@id' => $paragraph->id(),
              '@file' => (empty($file_path) ? 'the specified file' : $file_path)
            ]
          );
          \Drupal::messenger()->addError($error);
          \Drupal::logger('uswds_hrsa')->error($error);
        }
      }
      catch (\Exception $e) {
        \Drupal::messenger()->addError($e->getMessage());
        \Drupal::logger('uswds_hrsa')->error($e->getMessage());
      }
      break;

    case 'react_app':
      $props = [];
      if (
        ($properties = $paragraph->field_react_container_properties->getValue())
        && !empty($properties[0]['value'])
      ) {
        foreach (array_filter(preg_split("/[\n\r]+/", $properties[0]['value'])) as $p) {
          $split = explode('|', $p);
          $props[$split[0]] = $split[1];
        }
      }
      $variables['react_container_props'] = $props;

      $variables['react_wrapper_classes'] = [
        'react-app',
      ];

      if (
        !$paragraph->field_show_inline
        || !$paragraph->field_show_inline->value
      ) {
        $variables['react_wrapper_classes'][] = 'react-app-wide';
      }

    case 'uswds_hrsa_grid_columns':
      $variables['hrsa_background_wide'] = (
      !!($wide_hero = $paragraph->field_hrsa_wide_hero)
        && !!$wide_hero->value
      );
      break;

    case 'hrsa_uswds_modal':
      // prevent extra markup from surrounding the link_text value by
      // rendering it here instead of in twig.
      $variables['field_modal_link_text'] = $paragraph->field_modal_link_text->value;

      // set up the URL trigger values
      if ($url_trigger = $paragraph->field_url_trigger->value) {
        $url_trigger = explode('|', $url_trigger, 2);
        $variables['url_trigger_key'] = $url_trigger[0];
        $variables['url_trigger_value'] = 1 < count($url_trigger) ? $url_trigger[1] : TRUE;
      }
      break;

    case 'hrsa_process_list':
      // It's easy to get this field's label in twig, but hard to get the raw
      // value, so fetching it here.
      $variables['field_numbering_style'] = $paragraph->field_numbering_style->value;
      break;

    case 'hrsa_process_list_item':
      static $process_list_parents = [];
      $pid = $paragraph->parent_id->value;
      if (empty($process_list_parents[$pid])) {
        $process_list_parents[$pid] = Paragraph::load($pid);
      }
      $variables['uses_images'] = !!$process_list_parents[$pid]->field_process_list_images->value;
      break;

    case 'hrsa_link':
      $variables['in_modal'] = 'hrsa_uswds_modal' == $paragraph->getParentEntity()->bundle();
      $variables['content']['field_hrsa_link_style'][0]['#machine'] = $paragraph->field_hrsa_link_style->value;
      break;

    case 'uswds_hrsa_card':
      $text = $paragraph->field_hrsa_text->value;

      // If the card has any modals set, then insert them where the placeholders
      // are.
      $builder = function($type, $modal) {
        $renderer = \Drupal::service('renderer');
        $viewBuilder = \Drupal::entityTypeManager()->getViewBuilder('paragraph');
        $build = $viewBuilder->view($modal);
        $build['#hrsa_modal'] = $type;
        return $renderer->render($build);
      };

      if (
        !!$paragraph->field_modals
        && !!$paragraph->field_modals->count()
        && ($modals = Paragraph::load($paragraph->field_modals->target_id))
        && !!$modals->field_hrsa_uswds_modals->count()
      ) {
        foreach ($modals->field_hrsa_uswds_modals->getValue() as $modal) {
          if (
            !!($modal = Paragraph::load($modal['target_id']))
            && !!($id = '[modal:' . $modal->field_element_id->value . ']')
            && str_contains($text, $id)
          ) {
            $text = str_replace($id, $builder('button', $modal), $text);
            $text .= $builder('modal', $modal);
          }
        }
      }

      $variables['field_hrsa_text'] = $text;
      break;
  }

  // Pull paragraph style field values into the template
  if (
    $paragraph &&
    $paragraph->hasField('field_paragraph_style') &&
    !$paragraph->get('field_paragraph_style')->isEmpty()
  ) {
    $styles = $paragraph->get('field_paragraph_style')->style;
    $styles = $styles ? unserialize($styles) : [];
    $wrapper = $paragraph->get('field_paragraph_style')->wrapper;

    $variables['paragraph_style__styles'] = array_map(fn($s) => "paragraph-style--{$s}", $styles);
    $variables['paragraph_style__wrapper'] = $wrapper;
  }
  else {
    $variables['paragraph_style__styles'] = ['paragraph-style--size--full-width'];
    $variables['paragraph_style__wrapper'] = 'container';
  }
}

/**
 * Implements theme_preprocess_HOOK()
 *
 * Apply the selected layout class to the boxes container.
 */
function uswds_hrsa_preprocess_paragraph__hrsa_featured_content_boxes(&$variables)
{
  if (
    !empty($variables['paragraph'])
    && !!($paragraph = $variables['paragraph'])
    && $paragraph->hasField('field_hrsa_boxes_layout')
    && !!($value = $paragraph->field_hrsa_boxes_layout->getValue())
    && !empty($value[0]['value'])
  ) {
    $variables['boxes_layout_class'] = $value[0]['value'];
  }
}
