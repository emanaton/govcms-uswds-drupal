(function ($, Drupal) {

  'use strict';

  function addScrollableTable(ct, table, tableContentSection) {
    //Display a scrollable table for large tables.
    $(table, ct).each(function () {
      var contentwidth = $(tableContentSection).innerWidth();
      var $tableWrapper = $(this).parent();
      // Cache vars for table width and height
      var tablewidth = $(this).innerWidth();
      var tableheight = $(this).innerHeight();

      if ((tablewidth > contentwidth)) {
        if ($(this).is(':not(.usa-table)')) {
          $(this).addClass('usa-table');
        }
        if ($tableWrapper.is(':not(.usa-table-container--scrollable)')) {
          $(this).wrap('<div class="usa-table-container--scrollable" tabindex="0"></div>');
        }
        //if a table is higher than 2000px, the table cell will be nowrap to make the table shorter.
        if (tableheight > 2000) {
          $(this).find('td').css('white-space', 'nowrap');
        }
      }
    });
  };

  Drupal.behaviors.responsive_table = {
    attach: function (context) {
      var screenWidth = $(window).width();

      //On resize targets for medium and small screens
      if ((screenWidth < 1200)) {
        //Tables inside NMMHH modal
        addScrollableTable(context, '.usa-modal__main .usa-prose table', '.usa-modal__main .usa-prose');
        $(window).resize(function () {
          //Tables inside body content
          addScrollableTable(context, '.region.region-content table', '.region.region-content');
          addScrollableTable(context, '.usa-modal__main .usa-prose table', '.usa-modal__main .usa-prose');
        });
      } else {
        addScrollableTable(context, '.region.region-content table', '.region.region-content');
        addScrollableTable(context, '.usa-modal__main .usa-prose table', '.usa-modal__main .usa-prose');
      }
    }
  }

})(jQuery, Drupal);
