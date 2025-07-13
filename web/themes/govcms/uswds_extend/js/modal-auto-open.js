(function ($, Drupal) {

  'use strict';

  /**
   * This behavior responds to any modal markup that has the required `url-trigger-key` property. If the value of that
   * property exists as a URL parameter, then the modal is opened on page load. Optionally, a `url-trigger-value`
   * value may also exist; if it does, then the modal will only be opened if the corresponding URL parameter is set to
   * equal that value.
   */
  Drupal.behaviors.uswds_extend_modal_auto_open = {
    attach: function (context) {
      // Only act on modals that have the trigger key, and only act on them a
      // single time, tagging them with "uswds-extend-modal" via once() to prevent
      // duplicate runs.
      const els = once('uswds-extend-modal', '[data-open-modal][url-trigger-key]', context);

      // Exit out gracefully and early if the currently processed context has no
      // applicable targets.
      if (!els.length) {
        return;
      }

      let searchParams = new URLSearchParams(window.location.search);

      $(document).ready(function() {
        $(els).each(function(i, el) {
          let $el = $(el);
          let trigger_key = $el.attr('url-trigger-key');
          let trigger_value = $el.attr('url-trigger-value');

          if (
            // If the trigger key assigned for this modal (in the paragraph
            // config) to display at load is present in the current URL...
            searchParams.has(trigger_key)
            // ... and if there is no value set for this modal, or if the value
            // assigned to the key in the URL matches the value for this
            // modal...
            && (
              !trigger_value
              || searchParams.get(trigger_key) == trigger_value
            )
          ) {
            // ... then open the modal when the page finishes loading (as this
            // is all wrapped in a $(document).ready() function).
            $el[0].click();
          }
        });
      });
    }
  }

})(jQuery, Drupal);
