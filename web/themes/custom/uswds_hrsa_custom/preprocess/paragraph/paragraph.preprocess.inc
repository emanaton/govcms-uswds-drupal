<?php

/**
 * @file
 * Paragraph preprocessing.
 */
use Drupal\Core\Template\Attribute;

/**
 * Implements theme_preprocess_HOOK()
 *
 * Apply the selected layout class to the boxes container.
 */
function uswds_hrsa_custom_preprocess_paragraph__hrsa_featured_content_boxes(&$variables) {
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

/**
 * Implements theme_preprocess_HOOK()
 */
function uswds_hrsa_custom_preprocess_paragraph__hrsa_organization_chart(&$variables) {
  $paragraph = $variables['paragraph'];
  $term = $paragraph->organization_chart_parent->entity;
  $office_types = $term->office_type->getSettings()['allowed_values'];
  $variables['oc_list'] = [
    _uswds_hrsa_custom_term_to_orgchart_entry($term, $office_types)
  ];

  $variables['oc_chart'] = _uswds_hrsa_custom_items_to_orgchart($variables['oc_list']);

  $variables['attributes']['class'][] = 'hrsa-oc';

  // TODO: only clear cache if taxonomy has changed?
//  $variables['#cache']['tags'][] = 'taxonomy_term_list';
    $variables['#cache']['max-age'] = 0;
}

function _uswds_hrsa_custom_term_to_orgchart_entry($term, $office_types) {
  return [
    'name' => $term->name->value,
    'description' => $term->description->value,
    'attributes' => new Attribute([
      'id' => 'hrsa-oc-term-' . $term->tid->value,
      'class' => ['hrsa-oc-' . $term->office_type->value],
    ]),
    'office_type_id' => $term->office_type->value,
    'office_type' => $office_types[$term->office_type->value],
    'url' => (
      empty($first = $term->org_chart_office_link->first())
        ? NULL
        : $first->getUrl()
    ),
    'children' => _uswds_hrsa_custom_taxonomy_to_array($term, $office_types),
    'weight' => $term->getWeight(),
  ];
}

function _uswds_hrsa_custom_taxonomy_to_array($parent_term, $office_types) {
  $vid = $parent_term->bundle();
  $parent_tid = $parent_term->tid->value;
  $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid, $parent_tid, 1, TRUE);
  $children = [];

  foreach ($terms as $term) {
    $children[] = _uswds_hrsa_custom_term_to_orgchart_entry($term, $office_types);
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
function _uswds_hrsa_custom_items_to_orgchart($items, $_level = 0, $_dr_info = FALSE, $_layout = 'full') {
//  $prettify = FALSE;
  $position_class_suffix = [
    1 => 'fl', // far left
    2 => 'l',
    3 => 'm',
    4 => 'r',
    5 => 'fr', // far right
  ];
  $oc = [];
//  $force_single_left = theme_get_setting('hrsa_org_chart_single_left');
  $force_single_left = TRUE;

  if (0 == $_level) {
    $class = ['org-chart__wrapper-single'];
    if ('narrow' == $_layout) {
      $class[] = 'org-chart__wrapper-narrow';
    }
    $oc[] = _uswds_hrsa_custom_create_wrapper_array($class, _uswds_hrsa_custom_items_to_orgchart($items, $_level + 1, FALSE, $_layout));
    return $oc;
  }
  elseif (1 == $_level) {
    // Collect the top level direct-report elements and remove them from the tree
    $dr = [];
    $child_bureaus = 0;
    foreach ($items[0]['children'] as &$child) {
      if ('direct' == $child['office_type_id']) {
        $dr[] = _uswds_hrsa_custom_create_office_array($child);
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

    $oc[] = _uswds_hrsa_custom_create_grid_array(
      ['org-chart__wrapper-header'],
      [
        _uswds_hrsa_custom_create_grid_array(['org-chart__wrapper-single', 'org-chart__child-left'], $dr[0]),
        _uswds_hrsa_custom_create_office_array($items[0]),
        _uswds_hrsa_custom_create_grid_array(['org-chart__wrapper-single', 'org-chart__child-right'], $dr[1]),
      ]
    );

    return array_merge($oc, _uswds_hrsa_custom_items_to_orgchart(
      $items[0]['children'],
      $_level + 1,
      $_dr_info,
      ($_split_layout ? 'split' : $_layout)
    ));
  }
  elseif ('split' == $_layout) {
    $oc[] = _uswds_hrsa_custom_create_grid_array(
      ['org-chart__wrapper-split'],
      array_merge(
        _uswds_hrsa_custom_items_to_orgchart([$items[0]], 0, FALSE, 'narrow'),
        _uswds_hrsa_custom_items_to_orgchart([$items[1]], 0, FALSE, 'narrow')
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
        $children[] = _uswds_hrsa_custom_create_office_array($child);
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

      $oc[] = _uswds_hrsa_custom_create_grid_array($class, $children);

      if (
        $last_item
        && !empty($next_rows)
      ) {
        $next_rows = _uswds_hrsa_custom_items_to_orgchart(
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
function _uswds_hrsa_custom_create_wrapper_array($class = [], $children = NULL) {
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
function _uswds_hrsa_custom_create_grid_array($class = [], $children = NULL) {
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
function _uswds_hrsa_custom_create_office_array($office) {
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
