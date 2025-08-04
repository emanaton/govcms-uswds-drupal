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
function uswds_extend_preprocess_paragraph(&$variables) {
  $paragraph = Paragraph::load($variables['paragraph']->id->value);
  $paragraph = \Drupal::service('entity.repository')->getTranslationFromContext($paragraph);

  switch ($paragraph->getType()) {
    case 'callout_key_info':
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

    case 'uswds_alert':
      $paragraph = $variables['paragraph'];
      $variables['attributes']['class'][] = 'usa-alert';
      $variables['attributes']['class'][] = 'field';
      $options = $paragraph->field_uswds_alert_options->getValue();
      foreach ($options as $option) {
        $variables['attributes']['class'][] = 'usa-alert--' . $option['value'];
      }
      $variables['attributes']['class'][] = 'usa-alert--' . $paragraph->field_uswds_alert_type->value;

      break;

    case 'accordion':
      if (!array_key_exists('classes', $variables)) {
        $variables['classes'] = [];
      }
      // these classes used to be added automatically, but stopped for some
      // reason, so adding them back in for the sake of theming.
      $variables['classes'] = array_merge($variables['classes'], [
        'paragraph',
        'paragraph--type--accordion',
      ]);
      break;

    case 'accordion_item':
      $variables['accordion_id'] = (
      !!($set_id = $paragraph->get('field_accordion_id')->value)
        ? $set_id
        : 'accordion-' . $variables['paragraph']->id->value
      );
      break;

    case 'hero':
      $variables['formatted'] = 'plain_text' != (
        !empty($paragraph->field_callout_content)
        && !empty($paragraph->field_callout_content->format)
          ? $paragraph->field_callout_content->format
          : 'plain_text'
        );

      $variables['hero_wide'] = (
        !!($wide_hero = $paragraph->field_wide_hero)
        && !!$wide_hero->value
      );

      $variables['background_clip'] = (
      !!($background_clip = $paragraph->field_background_clip)
        && !!$background_clip->value
      );

      $variables['limit_lines'] = (
        $paragraph->field_limit_lines
        && !!($paragraph->field_limit_lines->getValue())
          ? $paragraph->field_limit_lines->value
          : 0
      );

      $variables['limit_lines_label_exp'] = (
        !!$variables['limit_lines']
        && $paragraph->field_limit_lines_label_exp
        && !!($paragraph->field_limit_lines_label_exp->getValue())
          ? $paragraph->field_limit_lines_label_exp->value
          : ''
      );

      $variables['limit_lines_label_con'] = (
        !!$variables['limit_lines']
        && $paragraph->field_limit_lines_label_con
        && !!($paragraph->field_limit_lines_label_con->getValue())
          ? $paragraph->field_limit_lines_label_con->value
          : ''
      );

      break;

    case 'image_map':
      $variables['#attached']['library'][] = 'uswds_extend/image_map';

      // Generate javascript DrupalSettings object to run popup and accorion
      // portions of the map.
      $IDs = [];
      $file_storage = \Drupal::entityTypeManager()->getStorage('file');
      foreach ($paragraph->field_image_map_elements->getValue() as $element) {
        $e = \Drupal\paragraphs\Entity\Paragraph::load( $element['target_id'] );
        $id = $e->field_image_map_id->getValue();
        $popup = $e->field_image_map_popup->getValue();
        $title = $e->field_image_map_popup_title->getValue();
        $IDs[$id[0]['value']] = [
          'id' => $id[0]['value'],
          'icon' => '',
          'title' => $title[0]['value'],
          'popup' => $popup[0]['value'],
        ];
        if (
          ($icon = $e->field_image_map_icon->getValue())
          && !empty($icon[0]["target_id"])
          && ($file = $file_storage->load($icon[0]["target_id"]))
        ) {
          $IDs[$id[0]['value']]['icon'] = file_get_contents($file->getFileUri());
        }
      }

      $variables['#attached']['drupalSettings']['uswds_extend']['image_map'][$paragraph->id()] = $IDs;

      // Preload the SVG content and load the background image into it (if a
      // background image is provided).
      $svg = '';
      if (
        ($svg_file = $paragraph->field_image_map_svg->getValue())
        && ($svg_file = File::load($svg_file[0]['target_id']))
        && ($svg_file = file_get_contents($svg_file->getFileUri()))
      ) {
        $svg = $svg_file;

        if (
          ($background_file = $paragraph->field_image_map_background->getValue())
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

    case 'uswds_alert':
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
          \Drupal::logger('uswds_extend')->error($error);
        }
      }
      catch (\Exception $e) {
        \Drupal::messenger()->addError($e->getMessage());
        \Drupal::logger('uswds_extend')->error($e->getMessage());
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

    case 'uswds_grid_columns':
      $variables['background_wide'] = (
      !!($wide_hero = $paragraph->field_wide_hero)
        && !!$wide_hero->value
      );
      break;

    case 'uswds_extend_modal':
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

    case 'process_list':
      // It's easy to get this field's label in twig, but hard to get the raw
      // value, so fetching it here.
      $variables['field_numbering_style'] = $paragraph->field_numbering_style->value;
      break;

    case 'process_list_item':
      static $process_list_parents = [];
      $pid = $paragraph->parent_id->value;
      if (empty($process_list_parents[$pid])) {
        $process_list_parents[$pid] = Paragraph::load($pid);
      }
      $variables['uses_images'] = !!$process_list_parents[$pid]->field_process_list_images->value;
      break;

    case 'button_link':
      $variables['in_modal'] = 'uswds_extend_modal' == $paragraph->getParentEntity()->bundle();
      $variables['content']['field_button_link_style'][0]['#machine'] = $paragraph->field_button_link_style->value;
      break;

    case 'uswds_card':
      $text = $paragraph->field_uswds_extend_text->value;

      // If the card has any modals set, then insert them where the placeholders
      // are.
      $builder = function($type, $modal) {
        $renderer = \Drupal::service('renderer');
        $viewBuilder = \Drupal::entityTypeManager()->getViewBuilder('paragraph');
        $build = $viewBuilder->view($modal);
        $build['#uswds_extend_modal'] = $type;
        return $renderer->render($build);
      };

      if (
        !!$paragraph->field_modals
        && !!$paragraph->field_modals->count()
        && ($modals = Paragraph::load($paragraph->field_modals->target_id))
        && !!$modals->field_uswds_extend_modals->count()
      ) {
        foreach ($modals->field_uswds_extend_modals->getValue() as $modal) {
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

      $variables['field_uswds_extend_text'] = $text;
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
function uswds_extend_preprocess_paragraph__featured_content_boxes(&$variables)
{
  if (
    !empty($variables['paragraph'])
    && !!($paragraph = $variables['paragraph'])
    && $paragraph->hasField('field_boxes_layout')
    && !!($value = $paragraph->field_boxes_layout->getValue())
    && !empty($value[0]['value'])
  ) {
    $variables['boxes_layout_class'] = $value[0]['value'];
  }
}

/**
 * Implements theme_preprocess_HOOK()
 */
function uswds_extend_preprocess_paragraph__organization_chart(&$variables) {
  $paragraph = $variables['paragraph'];
  $term = $paragraph->organization_chart_parent->entity;
  $office_types = $term->office_type->getSettings()['allowed_values'];
  $variables['oc_list'] = [
    _uswds_extend_term_to_orgchart_entry($term, $office_types)
  ];

  $variables['oc_chart'] = _uswds_extend_items_to_orgchart($variables['oc_list']);

  $variables['attributes']['class'][] = 'org-oc';

  // TODO: only clear cache if taxonomy has changed?
  //  $variables['#cache']['tags'][] = 'taxonomy_term_list';
  $variables['#cache']['max-age'] = 0;
}

function _uswds_extend_term_to_orgchart_entry($term, $office_types) {
  return [
    'name' => $term->name->value,
    'description' => $term->description->value,
    'attributes' => new Attribute([
      'id' => 'org-oc-term-' . $term->tid->value,
      'class' => ['org-oc-' . $term->office_type->value],
    ]),
    'office_type_id' => $term->office_type->value,
    'office_type' => $office_types[$term->office_type->value],
    'url' => (
    empty($first = $term->org_chart_office_link->first())
      ? NULL
      : $first->getUrl()
    ),
    'children' => _uswds_extend_taxonomy_to_array($term, $office_types),
    'weight' => $term->getWeight(),
  ];
}

function _uswds_extend_taxonomy_to_array($parent_term, $office_types) {
  $vid = $parent_term->bundle();
  $parent_tid = $parent_term->tid->value;
  $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid, $parent_tid, 1, TRUE);
  $children = [];

  foreach ($terms as $term) {
    $children[] = _uswds_extend_term_to_orgchart_entry($term, $office_types);
  }

  return $children;
}


/**
 * Generate an array suitable for rendering an org chart via associated twig.
 *
 * @param array $items
 * @param int $_level
 * @param false $_dr_info
 *
 * @return array
 *
 * Return array will be similar to:
 *
 * [
 *   [
 *     'type' => 'grid',
 *     'attributes' => ['class' => 'org-chart__wrapper org-chart__wrapper-header'],
 *     'children' => [
 *       [
 *         'type' => 'grid',
 *         'attributes' => ['class' => 'org-chart__wrapper org-chart__wrapper-single org-chart__child-left'],
 *         'children' => [
 *           [
 *             'type' => 'office',
 *             'attributes' => ['class' => 'org-chart__office org-chart__office-direct'],
 *             'name' => 'Executive Office',
 *           ],
 *           [
 *             'type' => 'office',
 *             'attributes' => ['class' => 'org-chart__office org-chart__office-direct'],
 *             'name' => 'Division of Policy and Shortage Designation',
 *           ],
 *         ],
 *       ],
 *     ],
 *   ],
 *     'type' => 'office',
 *     'attributes' => ['class' => 'org-chart__office org-chart__office-direct'],
 *     'name' => 'Executive Office',
 *   [
 *
 *   ]
 * ]
 */
function _uswds_extend_items_to_orgchart($items, $_level = 0, $_dr_info = FALSE, $_layout = 'full') {
  //  $prettify = FALSE;
  $position_class_suffix = [
    1 => 'fl', // far left
    2 => 'l',
    3 => 'm',
    4 => 'r',
    5 => 'fr', // far right
  ];
  $oc = [];
  $force_single_left = TRUE;

  if (0 == $_level) {
    $class = ['org-chart__wrapper-single'];
    if ('narrow' == $_layout) {
      $class[] = 'org-chart__wrapper-narrow';
    }
    $oc[] = _uswds_extend_create_wrapper_array($class, _uswds_extend_items_to_orgchart($items, $_level + 1, FALSE, $_layout));
    return $oc;
  }
  elseif (1 == $_level) {
    // Collect the top level direct-report elements and remove them from the tree
    $dr = [];
    $child_bureaus = 0;
    foreach ($items[0]['children'] as &$child) {
      if ('direct' == $child['office_type_id']) {
        $dr[] = _uswds_extend_create_office_array($child);
        $child = NULL;
      }
      elseif ('bureau' == $child['office_type_id']) {
        $child_bureaus++;
      }
    }
    $items[0]['children'] = array_filter($items[0]['children']);

    // Detect if this is a two column layout, which is triggered by the top
    // level having exactly two children that are both of type "bureau".
    $_split_layout = (
      $child_bureaus == count($items[0]['children'])
      && 2 == $child_bureaus
    );

    $dr = array_chunk($dr, (2 < count($dr) ? 2 : 1));
    if (empty($dr[0])) {
      $dr[0] = [];
    }
    if (empty($dr[1])) {
      if ($force_single_left) {
        $dr[1] = [];
      }
      else {
        array_unshift($dr, []);
      }
    }

    $oc[] = _uswds_extend_create_grid_array(
      ['org-chart__wrapper-header'],
      [
        _uswds_extend_create_grid_array(['org-chart__wrapper-single', 'org-chart__child-left'], $dr[0]),
        _uswds_extend_create_office_array($items[0]),
        _uswds_extend_create_grid_array(['org-chart__wrapper-single', 'org-chart__child-right'], $dr[1]),
      ]
    );

    return array_merge($oc, _uswds_extend_items_to_orgchart(
      $items[0]['children'],
      $_level + 1,
      $_dr_info,
      ($_split_layout ? 'split' : $_layout)
    ));
  }
  elseif ('split' == $_layout) {
    $oc[] = _uswds_extend_create_grid_array(
      ['org-chart__wrapper-split'],
      array_merge(
        _uswds_extend_items_to_orgchart([$items[0]], 0, FALSE, 'narrow'),
        _uswds_extend_items_to_orgchart([$items[1]], 0, FALSE, 'narrow')
      )
    );

    return $oc;
  }
  else {
    $items = array_chunk($items, 'narrow' == $_layout ? 2 : 4);
    $items_count = count($items);

    //    // Keeping this bit of code for reference in case we want to do something
    //    // like it down the road. The notion here is that rather than ending the org
    //    // chart in a flat line of offices, they can taper down in a more
    //    // aesthetically pleasing way.
    //    if (
    //      $prettify
    //      && 2 == $_level
    //      && 0 < ($count_last_index = max(array_keys($items)))
    //      && ($count_last = count($items[$count_last_index]))
    //      && 4 > $count_last
    //    ) {
    //      switch ($count_last) {
    //        case 3:
    //          $items[$count_last_index + 1][] = array_pop($items[$count_last_index]);
    //          break;
    //        case 1:
    //          $temp = array_pop($items[$count_last_index - 1]);
    //          array_unshift($items[$count_last_index], $temp);
    //      }
    //    }

    // For wide layouts, if the last row is a single item, then move it to the
    // previous row.
    if (
      0 < $items_count
      && 2 == $_level
      && 0 < ($count_last_index = max(array_keys($items)))
      && ($count_last = count($items[$count_last_index]))
      && 1 == $count_last
      && 'full' == $_layout
    ) {
      $items[$count_last_index - 1][] = $items[$count_last_index][0];
      unset($items[$count_last_index]);
      $items_count = count($items);
    }

    $next_rows = [];
    $next_rows_index = FALSE;
    foreach ($items as $i => $item) {
      $last_item = ($i + 1) == $items_count;
      $children = [];
      foreach ($item as $c => $child) {
        $children[] = _uswds_extend_create_office_array($child);
        if (!empty($child['children'])) {
          // NOTE: this logic is assuming that there will only ever be one third-level child, and that it will only be on the last row
          $next_rows = $child['children'];
          $next_rows_index = $c + 1;
        }
      }

      $children_count = count($children);
      $children_even = $children_count % 2 == 0;

      $class = [];

      if (!!$_dr_info) {
        $dr_single = 1 == $children_count;
        $class[] = 'org-chart__level-child';
        if ($dr_single) {
          $class[] = 'org-chart__child-single';
        }
        $position_class = 'org-chart__level-child-';

        // If there is only one item, then if the previous row was even,
        // make this row even, so that we can put a DR right under it.
        // If there are two items, then if the previous row was even, make this
        // row odd (and vice versa) so that we can have the two offset
        // underneath the parent
        if ($_dr_info['even']) {
          $_position_class = ($dr_single ? 4 : 5);
        }
        else {
          $_position_class = ($dr_single ? 5 : 4);
        }
        $position_class .= $_position_class;
        $class[] = 'org-chart__wrapper-' . $_position_class;

        $position_class_prev_row_size = $_dr_info['even'] ? 4 : 5;
        $position_class_row_remainder = ($position_class_prev_row_size - $_dr_info['count']) / 2;
        $position_past_halfway = ($position_class_prev_row_size / 2) < ($position_class_row_remainder + $_dr_info['index']);
        $position_class_row_index = ($_dr_info['index'] + $position_class_row_remainder);
        $position_class_row_index += ($_dr_info['even'] && $position_past_halfway ? 1 : 0);

        $position_class .= $position_class_suffix[$position_class_row_index];

        $class[] = $position_class;

      }
      else {
        $class[] = 'org-chart__wrapper-' . $children_count;
        if ($last_item) {
          $class[] = 'org-chart__level-last';
        }
      }

      $oc[] = _uswds_extend_create_grid_array($class, $children);

      if (
        $last_item
        && !empty($next_rows)
      ) {
        $next_rows = _uswds_extend_items_to_orgchart(
          $next_rows,
          $_level + 1,
          [
            'even' => $children_even,
            'count' => $children_count,
            'index' => $next_rows_index,
          ],
          $_layout
        );
        $oc[$i]['children'][$next_rows_index - 1]['attributes']['class'][] = 'org-chart__child-connect';
      }
      else {
        $next_rows = [];
      }

    }

    return array_merge($oc, $next_rows);
  }

}


/**
 * Generate an array suitable for the org chart twig to render into a wrapper.
 *
 * @param array $class
 * @param null $children
 *
 * @return array
 */
function _uswds_extend_create_wrapper_array($class = [], $children = NULL) {
  $class[] = 'org-chart';
  $class[] = 'org-chart__wrapper';
  return [
    'type' => 'wrapper',
    'attributes' => new Attribute([
      'class' => $class,
    ]),
    'children' => $children,
  ];
}

/**
 * Generate an array suitable for the org chart twig to render into a grid.
 *
 * @param array $class
 * @param null $children
 *
 * @return array
 */
function _uswds_extend_create_grid_array($class = [], $children = NULL) {
  $class[] = 'org-chart__wrapper';
  return [
    'type' => 'grid',
    'attributes' => new Attribute([
      'class' => $class,
    ]),
    'children' => $children,
  ];
}

/**
 * Generate an array suitable for the org chart twig to render into an office.
 *
 * @param $office
 *
 * @return array
 */
function _uswds_extend_create_office_array($office) {
  return [
    'type' => 'office',
    'attributes' => new Attribute([
      'class' => ['org-chart__office', 'org-chart__office-' . $office['office_type_id']],
    ]),
    'name' => $office['name'],
    'url' => $office['url'],
    'description' => $office['description'],
  ];
}
