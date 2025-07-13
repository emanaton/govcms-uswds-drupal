(function ($, Drupal) {

  // Co-branded menu
  Drupal.behaviors.mchb_crisis_block = {
    attach: function (context, settings) {
      jQuery("#hotline-modal", context).show();
      var $headerTopRegion = $('.region.region-header-top', context);
      // Check if the Header top region has MCHB crisis block and add a class
      // "margin-bottom-neg-128" to close the gap between the MCHB crisis block
      // and the site logo.
      if ($($headerTopRegion).find('.block--mchb-crisis-line').length > 0) {
        $($headerTopRegion).addClass('margin-bottom-neg-128');
      }
    }
  }

})(jQuery, Drupal);
