(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.faq = {
    attach: function (context) {

      var thehash = window.location.hash.substr(1);
      if (thehash.startsWith("faq")) {
        $('#' + thehash + '.usa-accordion').find('.usa-accordion__button').attr('aria-expanded','true');
      }

    }
  }


})(jQuery, Drupal);
