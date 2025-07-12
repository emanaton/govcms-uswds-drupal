<?php

namespace Drupal\hrsa_pinned_tweet\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure HRSA Pinned Tweet settings for this site.
 */
class HrsaPinnedTweetSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['hrsa_pinned_tweet.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'hrsa_pinned_tweet_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('hrsa_pinned_tweet.settings');

    // Add a markup field at the top of the form.
    $form['description'] = [
      '#type' => 'markup',
      '#markup' => $this->t('<p>This form allows you to configure the HRSA Pinned Tweet settings. Populate this
            form with the necessary API credentials and Twitter username to enable fetching and displaying the
            pinned tweet. Updating these settings will impact how the pinned tweet is retrieved and displayed on the site.</p>'),
    ];

    $form['api_key'] = [
      '#type' => 'textfield',
      '#title' => $this->t('API Key'),
      '#default_value' => $config->get('api_key'),
      '#description' => $this->t('Enter the API key for accessing the pinned tweet functionality.'),
      '#required' => TRUE,
    ];
    $form['api_secret_key'] = [
      '#type' => 'textfield',
      '#title' => $this->t('API Secret Key'),
      '#default_value' => $config->get('api_secret_key'),
      '#description' => $this->t('Enter the API secret key for accessing the pinned tweet functionality.'),
      '#required' => TRUE,
    ];
    $form['bearer_token'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Bearer Token'),
      '#default_value' => $config->get('bearer_token'),
      '#description' => $this->t('Enter the Bearer Token for accessing the Twitter API. This token is required for authentication and should be kept secure.'),
      '#required' => TRUE,
    ];
    $form['user_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Twitter Username'),
      '#default_value' => $config->get('user_name'),
      '#description' => $this->t('Enter the Twitter username (without the @ symbol) of the account whose pinned tweet should be fetched.'),
      '#required' => TRUE,
    ];

    $form['pinned_tweet_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Pinned Tweet ID'),
      '#default_value' => $config->get('pinned_tweet_id'),
      '#description' => $this->t('Enter the ID of the pinned tweet.'),
    ];

    // Add the button to invoke the function.
    $form['actions']['create_or_update_block'] = [
      '#type' => 'submit',
      '#value' => $this->t('Update Pinned Tweet Id'),
      '#submit' => ['::createOrUpdateBlockSubmit'],
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('hrsa_pinned_tweet.settings')
      ->set('api_key', $form_state->getValue('api_key'))
      ->set('api_secret_key', $form_state->getValue('api_secret_key'))
      ->set('bearer_token', $form_state->getValue('bearer_token'))
      ->set('user_name', $form_state->getValue('user_name'))
      ->set('pinned_tweet_id', $form_state->getValue('pinned_tweet_id'))
      ->save();

    parent::submitForm($form, $form_state);
  }

  /**
   * Custom submit handler for the 'Create or Update Block' button.
   */
  public function createOrUpdateBlockSubmit(array &$form, FormStateInterface $form_state) {
    // Call the custom function from the .module file.
    \Drupal::moduleHandler()->invoke('hrsa_pinned_tweet', 'update_hrsa_pinned_tweet_id');
  }

}
