(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.resourceListDisplayMore = {
    attach: function (context) {
      /*
      * we're showing 3 lines of text, times 1.5 for standard line height, times the current computed font-size
      * computing this number led to issues, so the rendered size of 3 lines is 81px
      * without hardcoding the number, the calculations would run before fonts loaded
      */
       var threeTextLines = 81;
      /*
      Function to toggle the height of the description text.
      Will be attached to the created <a> toggle below.
       */
      function uswdsExtendToggleDisplayMore(e) {
        e.preventDefault();
        $(e.target).closest('article').toggleClass('resource-list--description--open');
      }
      function uswdsExtendDescriptionLength(description, display_more) {
        if (description && description.offsetHeight > threeTextLines) {
          description.classList.add('resource-list--description--height-restrict');
          if (display_more) {
            description.insertAdjacentHTML(
              'afterend',
              '<a href="#" class="resource-list--description--toggle">'
                + '<span class="toggle-more">'
                  + (drupalSettings.uswds_extend.resource_view.reference_list_show_more_prefix_collapsed || 'Show More')
                + '</span>'
                + '<span class="toggle-less">'
                  + (drupalSettings.uswds_extend.resource_view.reference_list_show_more_prefix_expanded || 'Show Less')
                + '</span>'
                + ' '
                + (drupalSettings.uswds_extend.resource_view.reference_list_show_more_suffix || '')
              + '</a>',
            );
            $('.resource-list--description--toggle', $(description).parent())[0].addEventListener('click', uswdsExtendToggleDisplayMore);
          }
        }
      }

      var display_more =  context.querySelectorAll('.uswds-extend-resource-list-more .resource-list--description');
      var display_limit = context.querySelectorAll('.uswds-extend-resource-list-limit .resource-list--description');

      for (const el of display_more) {
        uswdsExtendDescriptionLength(el, true);
      }
      for (const el of display_limit) {
        uswdsExtendDescriptionLength(el, false);
      }
    }
  }

})(jQuery, Drupal);
