<?php

namespace Drupal\uswds_hrsa_module\Plugin\views\style;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render USWDS cards usually in combination with USWDS view mode
 *
 * @ingroup views_style_plugins
 *
 * @ViewsStyle(
 *   id = "hrsa_uswds_cards",
 *   title = @Translation("USWDS Cards"),
 *   help = @Translation("Render content in USWDS cards style"),
 *   theme = "uswds_card_style",
 *   display_types = { "normal" }
 * )
 *
 */
class HrsaUswdsCard extends StylePluginBase {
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

  /**
   * @inheritDoc
   */
  protected function defineOptions() {
    $options = parent::defineOptions();

    $options["column-mobile"] = ['default' => null];
    $options["column-mobile-lg"] = ['default' => null];
    $options["column-tablet"] = ['default' => null];
    $options["column-tablet-lg"] = ['default' => null];
    $options["column-desktop"] = ['default' => null];
    $options["column-desktop-lg"] = ['default' => null];
    $options["column-widescreen"] = ['default' => null];

    return $options;
  }

  /**
   * @inheritDoc
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);

    $form["column-mobile"] = $this->buildColumnElement('column-mobile', $this->options['column-mobile'] ?? '');
    $form["column-mobile-lg"] = $this->buildColumnElement('column-mobile-lg', $this->options['column-mobile-lg'] ?? '');
    $form["column-tablet"] = $this->buildColumnElement('column-tablet', $this->options['column-tablet'] ?? '');
    $form["column-tablet-lg"] = $this->buildColumnElement('column-tablet-lg', $this->options['column-tablet-lg'] ?? '');
    $form["column-desktop"] = $this->buildColumnElement('column-desktop', $this->options['column-desktop'] ?? '');
    $form["column-desktop-lg"] = $this->buildColumnElement('column-desktop-lg', $this->options['column-desktop-lg'] ?? '');
    $form["column-widescreen"] = $this->buildColumnElement('column-widescreen', $this->options['column-widescreen'] ?? '');

    return $form;
  }

  private function buildColumnElement($name, $value) {
    return [
      '#title' => 'Column width - ' . ucfirst(str_replace('column-', '', $name)),
      '#type' => 'select',
      '#options' => [
        '' => t('None'),
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5',
        '6' => '6',
        '7' => '7',
        '8' => '8',
        '9' => '9',
        '10' => '10',
        '11' => '11',
        '12' => '12',
      ],
      '#default_value' => $value,
    ];
  }

  /**
   * @inheritDoc
   */
  public function render() {
    $output = parent::render();

    if (!empty($output)) {
      foreach ($output as &$item) {
        $item['#options']['column_mobile'] = $this->options['column-mobile'];
        $item['#options']['column_mobile_lg'] = $this->options['column-mobile-lg'];
        $item['#options']['column_tablet'] = $this->options['column-tablet'];
        $item['#options']['column_tablet_lg'] = $this->options['column-tablet-lg'];
        $item['#options']['column_desktop'] = $this->options['column-desktop'];
        $item['#options']['column_desktop_lg'] = $this->options['column-desktop-lg'];
        $item['#options']['column_widescreen'] = $this->options['column-widescreen'];
      }
    }

    return $output;
  }
}
