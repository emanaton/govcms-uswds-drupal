(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.UswdsExtendLimitLines = {
    attach: function (context) {

      let els = $('[limit-lines]', context);
      $(els).each(function (i, el) {
        let $el = $(el);
        let fontSize = $el.css('font-size');
        let lineHeight = Math.floor(parseInt(fontSize.replace('px','')) * 1.5);
        let linesHeight = lineHeight * $el.attr('limit-lines');
        let $label = $el.siblings('.limit-lines-label');
        if ($el.innerHeight() > linesHeight) {
          $label.show();
          $el.css('height', linesHeight + 'px');
          $el.css('overflow', 'hidden');
          $label.click(function (event) {
            // Prevent following the link URL.
            event.preventDefault();

            if ($el.innerHeight() > linesHeight) {
              $el.css('height', linesHeight + 'px');
              $el.css('overflow', 'hidden');
              $label.removeClass('open');
            }
            else {
              $el.css('height', '');
              $el.css('overflow', '');
              $label.addClass('open');
            }
          });
        }
      });
    }
  }

})(jQuery, Drupal);
