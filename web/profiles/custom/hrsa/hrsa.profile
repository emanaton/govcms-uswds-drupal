<?php

/**
 * @file
 * Enables modules and site configuration for a hrsa site installation.
 */

use Drupal\contact\Entity\ContactForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_FORM_ID_alter() for install_configure_form().
 *
 * Allows the profile to alter the site configuration form.
 */
function hrsa_form_install_configure_form_alter(&$form, FormStateInterface $form_state) {
  $form['#submit'][] = 'hrsa_form_install_configure_submit';
}

/**
 * Submission handler to sync the contact.form.feedback recipient.
 */
function hrsa_form_install_configure_submit($form, FormStateInterface $form_state) {
  $site_mail = $form_state->getValue('site_mail');
  $contact_form = ContactForm::load('feedback');
  if ($contact_form instanceof ContactForm) {
    $contact_form->setRecipients([$site_mail])->trustData()->save();
  }
}
