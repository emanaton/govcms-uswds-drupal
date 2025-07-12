<?php

namespace Drupal\uswds_hrsa_module\Plugin\views\display_extender;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\uswds_hrsa_module\OptionalDisplayOptions;
use Drupal\views\Plugin\views\display_extender\DisplayExtenderPluginBase;
use Drupal\views\Plugin\views\style\StylePluginBase;
use Drupal\views\ViewExecutable;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * HRSA display extender plugin.
 *
 * @ingroup views_display_extender_plugins
 *
 * @ViewsDisplayExtender(
 *   id = "hrsa_display_extender",
 *   title = @Translation("HRSA display extender"),
 *   help = @Translation("HRSA settings for this view."),
 *   no_ui = FALSE
 * )
 */
class HrsaDisplayExtender extends DisplayExtenderPluginBase {

  use StringTranslationTrait;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    /** @var \Drupal\metatag_views\Plugin\views\display_extender\MetatagDisplayExtender */
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);

    return $instance;
  }

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();

    $options['token_eval_field_rewrite'] = ['default' => [
      'token_eval_field_rewrite' => FALSE,
    ]];

    $options['anchor_tag'] = ['default' => [
      'anchor_tag' => FALSE,
      'anchor_tag_text' => '',
      'anchor_tag_fragment' => '',
    ]];

    $options['optional_display'] = ['default' => [
      'optional_block_display' => [],
      'optional_block_hide' => [],
    ]];

    $options['combine_checkbox_filter'] = ['default' => [
      'combine_checkbox_filter' => FALSE,
      'combine_checkbox_filter_label' => '',
    ]];

    $options['hrsa_settings'] = ['default' => [
      'hrsa_formatting_attributes' => FALSE,
    ]];

    $options['reference_list'] = ['default' => [
      'reference_list_enabled' => FALSE,
      'reference_list_exposed_title' => '',
      'reference_list_suppress_headers' => [],
      'reference_list_show_more' => [],
      'reference_list_show_more_prefix_collapsed' => '',
      'reference_list_show_more_suffix' => '',
      'reference_list_show_more_prefix_expanded' => '',
    ]];

    return $options;
  }

  /**
   * Provide a form to edit options for this plugin.
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {

    switch ($form_state->get('section')) {
      case 'token_eval_field_rewrite':
        $form['#title'] .= $this->t('Rewrite Tokens');
        $form['description'] = [
          '#type' => 'markup',
          '#markup' =>
            '<div>'
            . '<p>'
            . $this->t(
              'When enabled, this will cause any tokens in field to be evaluated and replaced.',
            )
            . '</p>'
            . '</div>',
        ];
        $form['token_eval_field_rewrite'] = [
          '#type' => 'checkbox',
          '#title' => 'Enable token evaluation in fields.',
          '#default_value' => $this->options['token_eval_field_rewrite']['token_eval_field_rewrite'],
        ];
        break;
      case 'anchor_tag':
        $form['#title'] .= $this->t('Anchor Tag');
        $form['description'] = [
          '#type' => 'markup',
          '#markup' =>
            '<div>'
            . '<p>'
            . $this->t(
              'When enabled, this will cause an anchor tag to be generated with the view that can be targeted with a URL.',
            )
            . '</p>'
            . '</div>',
        ];
        $form['anchor_tag'] = [
          '#type' => 'checkbox',
          '#title' => 'Enable anchor tag for this view.',
          '#default_value' => $this->options['anchor_tag']['anchor_tag'],
        ];
        $states = [
          // Show the field only if the anchor tag is enabled.
          'visible' => [
            ':input[name="anchor_tag"]' => ['checked' => TRUE],
          ],
        ];
        $form['anchor_tag_text'] = [
          '#type' => 'textfield',
          '#title' => 'Anchor Tag Text/ID',
          '#description' => 'Value to insert in the anchor. This should have no spaces in it. If left blank, then the view\'s machine name will be used.',
          '#default_value' => $this->options['anchor_tag']['anchor_tag_text'],
          '#states' => $states,
        ];
        $form['anchor_tag_fragment'] = [
          '#type' => 'checkbox',
          '#title' => 'Add # target/anchor on view form submit and on navigation buttons.',
          '#default_value' => $this->options['anchor_tag']['anchor_tag_fragment'],
          '#states' => $states,
        ];
        break;
      case 'optional_display':
        $form['#title'] .= $this->t('Optional Display');
        $form['description'] = [
          '#type' => 'markup',
          '#markup' =>
            '<div>'
            . '<p>'
            . $this->t(
              "Select blocks to optionally display or hide.",
            )
            . '</p>'
            . '</div>',
        ];
        $form['optional_block_hide'] = [
          '#type' => 'checkboxes',
          '#title' => 'Optional Block Hide',
          '#default_value' => $this->options['optional_display']['optional_block_hide'],
          '#options' => OptionalDisplayOptions::makeVisibleOptions(),
        ];
        $form['optional_block_display'] = [
          '#type' => 'checkboxes',
          '#title' => 'Optional Block Display',
          '#default_value' => $this->options['optional_display']['optional_block_display'],
          '#options' => OptionalDisplayOptions::makeHiddenOptions(),
        ];
        break;
      case 'combine_checkbox_filter':
        $form['#title'] .= $this->t('Combine Checkboxes');
        $form['description'] = [
          '#type' => 'markup',
          '#markup' =>
            '<div>'
            . '<p>'
            . $this->t(
              'This combines any filters set as a checkbox into single fieldset formatted to HRSA standards with an optional label on the container.',
            )
            . '</p>'
            . '</div>',
        ];
        $form['combine_checkbox_filter'] = [
          '#type' => 'checkbox',
          '#title' => 'Combine filters that are checkboxes into a single field.',
          '#default_value' => $this->options['combine_checkbox_filter']['combine_checkbox_filter'],
        ];
        $form['combine_checkbox_filter_label'] = [
          '#type' => 'textfield',
          '#title' => 'Combined Filter Title',
          '#description' => 'Title value to display at the top of the combined checkbox filters.',
          '#default_value' => $this->options['combine_checkbox_filter']['combine_checkbox_filter_label'],
          '#states' => [
            // Show the field only if the reference list is enabled.
            'visible' => [
              ':input[name="combine_checkbox_filter"]' => ['checked' => TRUE],
            ],
          ],
        ];
        break;
      case 'hrsa_settings':
        $form['hrsa_formatting_attributes'] = [
          '#type' => 'entity_autocomplete',
          '#target_type' => 'taxonomy_term',
          '#title' => $this->t('HRSA Formatting Attributes'),
          '#description' => $this->t('Add class to the page.'),
          '#default_value' => (
            empty($this->options['hrsa_settings']['hrsa_formatting_attributes'])
              ? []
              : \Drupal\taxonomy\Entity\Term::load($this->options['hrsa_settings']['hrsa_formatting_attributes'][0]['target_id'])
          ),
          '#tags' => TRUE,
          '#selection_settings' => [
            'target_bundles' => ['hrsa_formatting_attributes'],
          ],
          '#weight' => '0',
        ];
        break;
      case 'reference_list':
        $form['#title'] .= $this->t('Reference List');
        $form['reference_list'] = [
          '#type' => 'container',
        ];
        $form['reference_list']['description'] = [
          '#type' => 'markup',
          '#markup' =>
            '<div>'
              . '<p>'
                . $this->t(
                  'The "Reference List" functionality is a special handling of views, mostly having to do with formatting. See other views that implement this feature for examples of what this formatting looks like (e.g. <a href="https://mchb.hrsa.gov/capacity-building-resources/search-resources" target="_blank">MCHB Resources</a>, and <strong><a href=":url" target="_blank">see the associated Help screen</a></strong> for an explanation of how to set a view up to take advanatage of this formatting.',
                  [
                    ':url' => Url::fromRoute('help.page', ['name' => 'uswds_hrsa_module'])->toString(),
                  ]
                )
              . '</p>'
            . '</div>',
        ];
        $form['reference_list']['reference_list_enabled'] = [
          '#type' => 'checkbox',
          '#title' => 'Enable "Reference List" functionality for this view',
          '#default_value' => $this->options['reference_list']['reference_list_enabled'],
        ];

        $states = [
          // Show the field only if the reference list is enabled.
          'visible' => [
            ':input[name="reference_list_enabled"]' => ['checked' => TRUE],
          ],
        ];

        $form['reference_list']['reference_list_exposed_title'] = [
          '#type' => 'textfield',
          '#title' => 'Exposed Form Title',
          '#description' => 'Title value to display at the top of the Views Exposed Fields form.',
          '#default_value' => $this->options['reference_list']['reference_list_exposed_title'],
          '#states' => $states,
        ];

        // Build out a list of headers that this view has implemented.
        $headers = [];
        foreach ($this->view->getHandlers('header') as $header) {
          $headers[$header['id']] = t('@id (@table => @field => @val)', [
            '@id' => $header['id'],
            '@table' => $header['table'],
            '@field' => $header['field'],
            // The different handler types provide different arrays of data.
            // Rather than pull identifying information out based on the
            // particular handler type, this line pulls the likely keys to
            // provide contextual information that the user can use to identify
            // the correct block(s) to suppress.
            '@val' => implode(' => ', array_intersect_key($header, array_flip(['target', 'view_to_insert', 'plugin_id']))),
          ]);
        }

        $form['reference_list']['reference_list_suppress_headers'] = [
          '#title' => 'Suppress Headers',
          '#type' => 'checkboxes',
          '#options' => !!$headers ? $headers : ['__na__' => 'This view has no headers...'],
          '#description' => 'Suppress the selected headers when results are displayed in the view.',
          '#default_value' => !!$headers && is_array($this->options['reference_list']['reference_list_suppress_headers']) ? $this->options['reference_list']['reference_list_suppress_headers'] : ['__na__'],
          '#disabled' => !$headers,
          '#states' => $states,
        ];
        $states['visible'][':input[name="reference_list_show_more"]'] = ['value' => 'more'];
        $form['reference_list']['reference_list_show_more_prefix_collapsed'] = [
          '#type' => 'textfield',
          '#title' => 'Show More Prefix, Collapsed',
          '#description' => 'The words to display at the beginning of the link to expand text when in a closed state.',
          '#default_value' => $this->options['reference_list']['reference_list_show_more_prefix_collapsed'],
          '#states' => $states,
        ];
        $form['reference_list']['reference_list_show_more_prefix_expanded'] = [
          '#type' => 'textfield',
          '#title' => 'Show More Prefix, Collapsed',
          '#description' => 'The words to display at the beginning of the link to expand text when in an open state.',
          '#default_value' => $this->options['reference_list']['reference_list_show_more_prefix_expanded'],
          '#states' => $states,
        ];
        $form['reference_list']['reference_list_show_more_suffix'] = [
          '#type' => 'textfield',
          '#title' => 'Show More Suffix',
          '#description' => 'The words to display at the end of the link whether opened or closed.',
          '#default_value' => $this->options['reference_list']['reference_list_show_more_suffix'],
          '#states' => $states,
        ];
        $form['reference_list']['reference_list_show_more'] = [
          '#type' => 'select',
          '#title' => 'Show More',
          '#description' => 'Limit the output of the Body content to a 3 text line summary and show more',
          '#default_value' => $this->options['reference_list']['reference_list_show_more'],
          '#options' => [
            'none' => 'None',
            'limit' => 'Limit to 3 Lines',
            'more' => 'Show More/Less',
          ],
          '#states' => $states,
        ];


        break;
    }
  }

  /**
   * Validate the options form.
   *
   * Keeping this commented out form for reference on the assumption that it may
   * be needed later, and that it may be difficult to locate the parent function
   * to override when/if this is needed.
   */
//  public function validateOptionsForm(&$form, FormStateInterface $form_state) {
//  }

  /**
   * Handle any special handling on the validate form.
   */
  public function submitOptionsForm(&$form, FormStateInterface $form_state) {
    $form_values = $form_state->cleanValues()->getValues();
    $section = $form_state->get('section');
    $values = array_key_exists($section, $this->options) ? $this->options[$section] : [];
    switch ($section) {
      case 'token_eval_field_rewrite':
        $values['token_eval_field_rewrite'] = $form_values['token_eval_field_rewrite'];
        break;
      case 'anchor_tag':
        $values['anchor_tag'] = $form_values['anchor_tag'];
        $values['anchor_tag_text'] = $form_values['anchor_tag_text'];
        $values['anchor_tag_fragment'] = $form_values['anchor_tag_fragment'];
        break;
      case 'optional_display':
        $values['optional_block_display'] = array_filter($form_values['optional_block_display']);
        $values['optional_block_hide'] = array_filter($form_values['optional_block_hide']);
        break;
      case 'combine_checkbox_filter':
        $values['combine_checkbox_filter'] = $form_values['combine_checkbox_filter'];
        $values['combine_checkbox_filter_label'] = $form_values['combine_checkbox_filter_label'];
        break;
      case 'hrsa_settings':
        $values['hrsa_formatting_attributes'] = $form_values['hrsa_formatting_attributes'];
        break;
      case 'reference_list':
        $values['reference_list_enabled'] = $form_values['reference_list_enabled'];
        $values['reference_list_exposed_title'] = $form_values['reference_list_exposed_title'];
        $values['reference_list_suppress_headers'] = $form_values['reference_list_suppress_headers'];
        $values['reference_list_show_more'] = $form_values['reference_list_show_more'];
        $values['reference_list_show_more_prefix_collapsed'] = $form_values['reference_list_show_more_prefix_collapsed'];
        $values['reference_list_show_more_prefix_expanded'] = $form_values['reference_list_show_more_prefix_expanded'];
        $values['reference_list_show_more_suffix'] = $form_values['reference_list_show_more_suffix'];
        break;
    }
    $this->options[$section] = $values;
  }

  /**
   * Set up any variables on the view prior to execution.
   */
  public function preExecute() {
    $this->view->hrsa_options = $this->options;
    echo '';
  }

  /**
   * Inject anything into the query that the display_extender handler needs.
   *
   * Keeping this commented out form for reference on the assumption that it may
   * be needed later, and that it may be difficult to locate the parent function
   * to override when/if this is needed.
   */
//  public function query() {
//  }

  /**
   * Provide the default summary for options in the views UI.
   *
   * This output is returned as an array.
   */
  public function optionsSummary(&$categories, &$options) {
    $categories['hrsa'] = [
      'title' => $this->t('HRSA Settings'),
      'column' => 'second',
    ];
    $optional_summary_hide_blocks = implode(', ', array_filter($this->options['optional_display']['optional_block_hide']));
    $optional_summary_display_blocks = implode(', ', array_filter($this->options['optional_display']['optional_block_display']));
    $options['optional_display'] = [
      'category' => 'hrsa',
      'title' => $this->t('Optional Display'),
      'value' =>
        (
          !empty($optional_summary_display_blocks)
            ? $this->t(
              'Show Blocks (@blocks)',
              [
                '@blocks' => $optional_summary_display_blocks,
              ]
            )
            : ''
        )
        . (
          !empty($optional_summary_display_blocks)
          && !empty($optional_summary_hide_blocks)
            ? ' and '
            : (
              !empty($optional_summary_display_blocks)
              || !empty($optional_summary_hide_blocks)
                ? ''
                : $this->t('None')
            )
        )
        . (
          !empty($optional_summary_hide_blocks)
            ? $this->t(
              'Hide Blocks (@blocks)',
              [
                '@blocks' => $optional_summary_hide_blocks,
              ]
            )
            : ''
        ),
    ];
    $options['combine_checkbox_filter'] = [
      'category' => 'hrsa',
      'title' => $this->t('Combine Checkbox Filters'),
      'value' =>
        !empty($this->options['combine_checkbox_filter']['combine_checkbox_filter'])
          ? $this->t('Enabled')
          : $this->t('Disabled'),
    ];
    $options['hrsa_settings'] = [
      'category' => 'hrsa',
      'title' => $this->t('HRSA Settings'),
      'value' =>
        !empty($this->options['hrsa_settings']['hrsa_formatting_attributes'])
          ? $this->t(\Drupal\taxonomy\Entity\Term::load($this->options['hrsa_settings']['hrsa_formatting_attributes'][0]['target_id'])->get('name')->value)
          : $this->t('Disabled'),
    ];
    $options['token_eval_field_rewrite'] = [
      'category' => 'hrsa',
      'title' => $this->t('Token Eval Field Rewrite'),
      'value' =>
        !empty($this->options['token_eval_field_rewrite']['token_eval_field_rewrite'])
          ? $this->t('Enabled')
          : $this->t('Disabled'),
    ];
    $options['reference_list'] = [
      'category' => 'hrsa',
      'title' => $this->t('Reference List'),
      'value' =>
        !empty($this->options['reference_list']['reference_list_enabled'])
          ? $this->t('Enabled')
          : $this->t('Disabled'),
    ];
    $options['anchor_tag'] = [
      'category' => 'hrsa',
      'title' => $this->t('Anchor Tag'),
      'value' => (
        !empty($this->options['anchor_tag']['anchor_tag'])
          ? (
            empty($this->options['anchor_tag']['anchor_tag_text'])
              ? $this->view->id()
              : $this->options['anchor_tag']['anchor_tag_text']
          )
          : $this->t('Disabled')
      ),
    ];
  }

  /**
   * Lists defaultable sections and items contained in each section.
   *
   * Keeping this commented out form for reference on the assumption that it may
   * be needed later, and that it may be difficult to locate the parent function
   * to override when/if this is needed.
   */
//  public function defaultableSections(&$sections, $section = NULL) {
//  }

}
