/**
 * @file
 * Sets up the summary for group members on vertical tabs of block forms.
 */

(function ($, Drupal) {

  'use strict';

  function optionalDisplaySummary(context) {
    // Determine if the condition has been enabled (the box is checked).
    var optionalDisplayChecked = $(context).find('[data-drupal-selector="edit-visibility-optional-display-optional-display"]:checked').length;
    // Determine if the negate condition has been enabled (the box is checked).
    var hideDefaultChecked = $(context).find('[data-drupal-selector="edit-visibility-optional-display-optional-display-default-hide"]:checked').length;

    if (optionalDisplayChecked) {
      if (hideDefaultChecked) {
        return Drupal.t("Can be displayed");
      }
      return Drupal.t("Can be hidden");
    }

    // The condition has not been enabled.
    return Drupal.t('Not restricted');
  }

  /**
   * Provide the summary information for the block settings vertical tabs.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Attaches the behavior for the block settings summaries.
   */
  Drupal.behaviors.blockSettingsSummaryGroupMember = {
    attach: function () {
      if (jQuery.fn.drupalSetSummary !== undefined) {
        // Set the summary on the vertical tab.
        $('[data-drupal-selector="edit-visibility-optional-display"]').drupalSetSummary(optionalDisplaySummary);
      }
    }
  };

}(jQuery, Drupal));
