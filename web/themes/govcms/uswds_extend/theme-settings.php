<?php

/**
 * @file
 * Custom theme setting form elements for the theme.
 */

use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function uswds_extend_form_system_theme_settings_alter(&$form, FormStateInterface &$form_state, $form_id = NULL) {

  $form['logo']['settings']['logo_url'] = [
    '#type' => 'textfield',
    '#title' => t('Custom URL'),
    '#default_value' => theme_get_setting('logo_url'),
    '#description' => t('Optionally set a URL for this logo; leave blank for &lt;front&gt;.'),
  ];
  $form['logo']['settings']['logo_alt_text'] = [
    '#type' => 'textfield',
    '#title' => t('Alt Text'),
    '#default_value' => theme_get_setting('logo_alt_text'),
    '#description' => t('Optionally set the title and alt text for this logo; leave blank for "Health Resources & Services Administration Home".'),
  ];

  $form['footer_style_fieldset'] = [
    '#type' => 'details',
    '#title' => t('Footer settings'),
    '#open' => TRUE,
    'uswds_extend_footer_sign_up' => [
      '#type' => 'checkbox',
      '#title' => t('Show sign up block above footer?'),
      '#default_value' => theme_get_setting('uswds_extend_footer_sign_up'),
    ],
    'uswds_extend_footer_sign_up_text' => [
      '#type' => 'textfield',
      '#title' => t('Sign up block text'),
      '#default_value' => theme_get_setting('uswds_extend_footer_sign_up_text'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_sign_up"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_sign_up_button_text' => [
      '#type' => 'textfield',
      '#title' => t('Sign up block button text'),
      '#default_value' => theme_get_setting('uswds_extend_footer_sign_up_button_text'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_sign_up"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_sign_up_button_url' => [
      '#type' => 'textfield',
      '#title' => t('Sign up block button url'),
      '#default_value' => theme_get_setting('uswds_extend_footer_sign_up_button_url'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_sign_up"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_widget' => [
      '#type' => 'checkbox',
      '#title' => t('Show widget in footer?'),
      '#default_value' => theme_get_setting('uswds_extend_footer_widget'),
    ],
    'uswds_extend_footer_widget_text' => [
      '#type' => 'textfield',
      '#title' => t('Footer widget text'),
      '#default_value' => theme_get_setting('uswds_extend_footer_widget_text'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_widget"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_widget_button_text' => [
      '#type' => 'textfield',
      '#title' => t('Footer widget button text'),
      '#default_value' => theme_get_setting('uswds_extend_footer_widget_button_text'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_widget"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_widget_button_big_padding' => [
      '#type' => 'checkbox',
      '#title' => t('Footer widget button big padding'),
      '#default_value' => theme_get_setting('uswds_extend_footer_widget_button_big_padding'),
    ],
    'uswds_extend_footer_widget_button_url' => [
      '#type' => 'textfield',
      '#title' => t('Footer widget button url'),
      '#default_value' => theme_get_setting('uswds_extend_footer_widget_button_url'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_widget"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_social' => [
      '#type' => 'checkbox',
      '#title' => t('Show social links block in footer?'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social'),
    ],
    'uswds_extend_footer_social_facebook' => [
      '#type' => 'textfield',
      '#title' => t('Facebook link'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social_facebook'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_social"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_social_twitter' => [
      '#type' => 'textfield',
      '#title' => t('Twitter link'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social_twitter'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_social"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_social_youtube' => [
      '#type' => 'textfield',
      '#title' => t('YouTube link'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social_youtube'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_social"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_social_linkedin' => [
      '#type' => 'textfield',
      '#title' => t('LinkedIn link'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social_linkedin'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_social"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_social_instagram' => [
      '#type' => 'textfield',
      '#title' => t('Instagram link'),
      '#default_value' => theme_get_setting('uswds_extend_footer_social_instagram'),
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_social"]' => ['checked' => TRUE],
        ],
      ],
    ],
    'uswds_extend_footer_contact' => [
      '#type' => 'checkbox',
      '#title' => t('Show contact link in footer?'),
      '#default_value' => theme_get_setting('uswds_extend_footer_contact'),
    ],
    'uswds_extend_footer_contact_info' => [
      '#type' => 'text_format',
      '#format' => theme_get_setting('uswds_extend_footer_contact_info')['format'],
      '#title' => t('Footer contact link text'),
      '#default_value' => theme_get_setting('uswds_extend_footer_contact_info')['value'],
      '#states' => [
        'visible' => [
          ':input[name="uswds_extend_footer_contact"]' => ['checked' => TRUE],
        ],
      ],
    ],
  ];

  // Add additional search key parameters.
  $form['search_fieldset']['uswds_search_keys'] = [
    '#type' => 'textarea',
    '#required' => TRUE,
    '#title' => t('Search Keys'),
    '#description' => t('Enter hidden values to include in the search form, each on a separate line, and each line with a pipe-separated key-value pair (e.g. "dc|9718" to add the hidden field of "dc" with a value of "9718"). At a minimum, this should include the "affiliate" value, which is usually the site\'s initialism; this field defaults to "affiliate|govcms".'),
    '#default_value' => theme_get_setting('uswds_search_keys') ?? 'affiliate|govcms',
  ];
  $form['search_fieldset']['uswds_search_key_utf8'] = [
    '#type' => 'checkbox',
    '#title' => t('Include UTF8 Key'),
    '#description' => t('Include the special <code>?utf8=' . htmlspecialchars('✓', ENT_HTML5, 'UTF-8') . '</code> formatting key.'),
    '#default_value' => theme_get_setting('uswds_search_key_utf8') ?? TRUE,
  ];
  $form['search_fieldset']['uswds_search_action'] = [
    '#type' => 'textfield',
    '#required' => TRUE,
    '#title' => t('Action'),
    '#description' => t('Destination URL for the search form; defaults to "https://search.usa.gov/search".'),
    '#default_value' => theme_get_setting('uswds_search_action') ?? 'https://search.usa.gov/search',
  ];

  // Only show these control on the current theme's settings page
  // (i.e. `uswds_extend`), and not on the child `uswds_extend_custom` theme
  // settings page.
  if (
    !!($build = $form_state->getBuildInfo())
    && isset($build['args'])
    && is_array($build['args'])
    && in_array('uswds_extend', $build['args'])
  ) {
    $form['theme_settings']['uwsds_extend_screen_width'] = [
      '#type' => 'select',
      '#required' => TRUE,
      '#title' => t('Screen Width'),
      '#options' => [
        '1024' => '1024',
        '1400' => '1400',
      ],
      '#description' => t('Select the default page width to use on this site.'),
      '#default_value' => theme_get_setting('uwsds_extend_screen_width') ?? '1024',
    ];
  }
}
