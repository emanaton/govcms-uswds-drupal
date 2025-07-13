
(function ($, Drupal) {

  'use strict';
  /*
  * This behavior to find a <sup> tag inside all <a> tags that starts with a #
  * symbol (footnotes) and fix the footnote link style by adding a
  * "footnote-link" class to the <a> tags.
  */
  Drupal.behaviors.footnote_link = {
    attach: function (context) {
      /*
      * Looks for all a tags with an href that starts with a # symbol, and
      * which have a sup tag inside. This pattern of elements is being assumed
      * here to only occur with footnotes
      */
      var $footnoteLink = $('main a[href^="#"]').find('sup');
      // Iterate over each matched <a> tag
      $($footnoteLink).each(function () {
        var $this = $(this);
        $this.parent('a[href^="#"]').attr('class', 'footnote-link');
      });
    }
  }

})(jQuery, Drupal);
