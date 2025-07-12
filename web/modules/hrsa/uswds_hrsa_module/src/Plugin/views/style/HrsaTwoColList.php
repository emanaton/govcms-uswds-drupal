<?php

namespace Drupal\uswds_hrsa_module\Plugin\views\style;

use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render a two column list.
 *
 * @ingroup views_style_plugins
 *
 * @ViewsStyle(
 *   id = "hrsa_two_col_list",
 *   title = @Translation("Two Column List"),
 *   help = @Translation("Render content in two column list style"),
 *   theme = "two_column_list",
 *   display_types = { "normal" }
 * )
 *
 */
class HrsaTwoColList extends StylePluginBase {
  /**
   * Does this Style plugin allow Row plugins?
   *
   * @var bool
   */
  protected $usesRowPlugin = TRUE;

  /**
   * Does the Style plugin support grouping of rows?
   *
   * @var bool
   */
  protected $usesGrouping = FALSE;
}
