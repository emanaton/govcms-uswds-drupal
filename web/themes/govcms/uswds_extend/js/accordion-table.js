(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.accordion_table = {
    attach: function (context) {

      $('.usa-accordion__content').on('focus', function () {
        if ($(this).has('table')) {
          let headers = $(this).find('table tr:first th');
          headers.each(function (index) {
            $(this).attr("tabindex", "0");
          });
        }
      });

    }
  }

})(jQuery, Drupal);
