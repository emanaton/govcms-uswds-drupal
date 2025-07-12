(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.accordionExpandableAll = {
    attach: function (context) {
      let collapse_all = 'Collapse all';
      let expand_all = 'Expand all';

      var $expandLink = $('.accordion-expand-all', context);
      var $accdButton = $('.usa-accordion__heading .usa-accordion__button', context);

      if (!drupalSettings.hasOwnProperty('hrsa_accordion')) {
        drupalSettings.hrsa_accordion = {
          iterator: 0
        };
      }

      if ($('.accordion-expand-holder', context).length) {
        var _i = drupalSettings.hrsa_accordion.iterator;
        $('.accordion-expand-holder', context).each(function () {
          _i++;
          $(this).find('.accordion-expand-all').attr('aria-controls', 'expandable-' + _i);
          // Set a unique ID for each accordion wrapper.
          $(this).next('.usa-accordion').attr('id', 'expandable-' + _i);
        });
        drupalSettings.hrsa_accordion.iterator = _i;
      }

      // Accordion opening functionality
      var openAccordion = function (selected) {
        if ($(selected).length > 0) {
          $(selected).prev('.usa-accordion__heading').find('.usa-accordion__button[aria-expanded="false"]').attr('aria-expanded', true);
          $(selected).attr('hidden', false);
        }
      }

      // Accordion closing functionality
      var closeAccordion = function (selected) {
        if ($(selected).length > 0) {
          $(selected).prev('.usa-accordion__heading').find('.usa-accordion__button[aria-expanded="true"]').attr('aria-expanded', false);
          $(selected).attr('hidden', true);
        }
      }

      // Check each accordion and open the appropriate panel.
      var checkOthers = function (el, others) {
        var otherElmCount = 0;
        // This only works the Multiselected accordions.
        var $expandElm = $(el).closest('.usa-accordion--multiselectable').prev('.accordion-expand-holder').find('.accordion-expand-all');

        // If Expand all text.
        if ($($expandElm).text() == expand_all) {
          for (var i = 0; i < others.length; i++) {
            if (others[i] != el) {
              if (($(others[i]).attr('aria-expanded')) == 'true') {
                //count open panel.
                otherElmCount++;
              }
            }
          }

          //All panels are open, changes to collapse all link.
          if (otherElmCount == (others.length - 1)) {
            $($expandElm).text(collapse_all).addClass('close').data('isAllOpen', true);
          }
        } else if ($($expandElm).text() == collapse_all) {
          for (var i = 0; i < others.length; i++) {
            if (others[i] != el) {
              if (($(others[i]).attr('aria-expanded')) == 'false') {
                //count close panel.
                otherElmCount++;
              }
            }
          }
          //All panels are close, changes to Expand all link.
          if (otherElmCount == (others.length - 1)) {
            $($expandElm).text(expand_all).removeClass('close').data('isAllOpen', false);
          }
        }
      };

      // Hook up the expand/collapse all.
      var expandAll = function (elm, ctrl) {
        var isAllOpen = !$(elm).data('isAllOpen');
        $('#' + ctrl + ' .usa-accordion__content').each(function (i) {
          isAllOpen ? openAccordion(this) : closeAccordion(this)
        });

        $(elm)
          .text(
            isAllOpen ?
            collapse_all :
            expand_all)
          .addClass(
            isAllOpen ?
            'close' :
            '')
          .removeClass(
            isAllOpen ?
            '' :
            'close')
          .data('isAllOpen', isAllOpen)
          .attr('aria-label', (
            (isAllOpen ? 'Collapse' : 'Expand')
            + ' All '
            + ($(elm).attr('accordion-title') ? $(elm).attr('accordion-title') + ' ' : '')
            + 'Accordions'
          ));
      }

      // Hook up the expand/collapse all on a accordion button is clicked.
      var changeExpandText = function (elm) {
        var $control = $(elm);
        var $accordionButton = $(elm).closest('.usa-accordion').find('.usa-accordion__heading .usa-accordion__button');

        //Call checkOthers function.
        checkOthers($control[0], $accordionButton);
      }

      //A expand/collapse link is clicked.
      $(once('bind-click-event', $expandLink)).click(function () {
        expandAll(this, $(this).attr('aria-controls'));
      });

      //A accordion button is clicked.
      $(once('bind-click-event', $accdButton)).click(function () {
        changeExpandText(this);
      });
    }
  }

})(jQuery, Drupal);
