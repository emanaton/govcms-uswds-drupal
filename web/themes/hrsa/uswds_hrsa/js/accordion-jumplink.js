(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.accordionInternalJumplink = {
    attach: function (context) {

      function openAccordionWithLink(hash) {
        var $hash = $(hash);
        if ($hash.parents('.usa-accordion__content').length > 0) {
          $hash.parents('.usa-accordion__content').prev('.usa-accordion__heading').find('.usa-accordion__button[aria-expanded="false"]').attr('aria-expanded', true);
          $hash.parents('.usa-accordion__content').attr('hidden', false);
          setTimeout(function() {
            document.querySelector(hash).scrollIntoView();
          }, 250);
        } else if ($hash.hasClass('usa-accordion__heading')) {
          $hash.find('.usa-accordion__button[aria-expanded="false"]').attr('aria-expanded', true);
          $hash.next('.usa-accordion__content').attr('hidden', false);
          setTimeout(function() {
            document.querySelector(hash).scrollIntoView();
          }, 250);
        }
      }

      $(document).ready(function() {
        if (window.location.hash.length) {
          openAccordionWithLink(window.location.hash);
        }
      });

      $(window).on('hashchange', function(e) {
        openAccordionWithLink(window.location.hash);
      } );

    }
  }

})(jQuery, Drupal);
