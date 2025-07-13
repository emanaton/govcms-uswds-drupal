(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.sidebarNav = {
    attach: function (context) {
      // When logged in, this behavior is getting called multiple times with
      // the entire menu in `context`, so taking the steps necessary here to
      // prevent multiple processing of the same menu by adding a
      // `sidenav-processed` class and not re-selecting elements that have
      // already been processed. Note that multiple processing causes tags to be
      // applied which break the expand functionality.
      let $sidenav = $('.usa-sidenav.usa-accordion', context).not('.sidenav-processed');
      let $currentLink = $('.usa-sidenav.usa-accordion .usa-current', context);

      // Accordion opening functionality.
      let openAccordion = function (selected) {
        if ($(selected).length > 0) {
          $(selected).next('.usa-accordion__heading').find('.usa-accordion__button[aria-expanded="false"]').attr('aria-expanded', true);
          $(selected).next('.usa-accordion__heading').next('.usa-accordion__content').attr('hidden', false);
        }
      }

      // Toggle accordion when clicking on empty links
      let toggleAccordion = function (event) {
        const $button = $(this).siblings('.usa-accordion__heading').find('.usa-accordion__button');
        const isExpanded = $button.attr('aria-expanded') === 'true';
        const contentId = $button.attr('aria-controls');

        $button.attr('aria-expanded', !isExpanded);
        $('#' + contentId).attr('hidden', isExpanded);

        event.preventDefault();
      };

      if (!drupalSettings.hasOwnProperty('uswds_extend_sidenav_accordion')) {
        drupalSettings.uswds_extend_sidenav_accordion = {
          iterator: 0
        };
      }

      if ($($sidenav).length) {
        $sidenav.addClass('sidenav-processed');
        let $accrdButton = $($sidenav).find('.usa-accordion__button');
        let _i = drupalSettings.uswds_extend_sidenav_accordion.iterator;
        $($accrdButton).each(function () {
          _i++;
          // Set the aria-controls for the accordion button.
          $(this).attr('aria-expanded', false).attr('aria-controls', 'sidenav-accordion-' + _i);
          // Set the id for the accordion content.
          $(this).parent('.usa-accordion__heading').next('.usa-sidenav__sublist').wrap('<div id="sidenav-accordion-' + _i + '"' + 'class="usa-accordion__content"></div>');

          // Check if the sibling link to this button's parent has an empty href
          const $parentDiv = $(this).parent('.usa-accordion__heading');
          const $siblingLink = $parentDiv.siblings('a.sidenav-link');

          if ($siblingLink.length && ($siblingLink.attr('href') === '' || $siblingLink.attr('href') === '#')) {
            // Make the link clickable to toggle the accordion
            $siblingLink.off('click.accordionToggle').on('click.accordionToggle', toggleAccordion);
            // Add a visual indicator that this link is expandable
            if (!$siblingLink.hasClass('expandable-link')) {
              $siblingLink.addClass('expandable-link');
            }
          }
        });
        drupalSettings.uswds_extend_sidenav_accordion.iterator = _i;
      }

      // Function to expand the first empty nested link in the immediate children
      let expandFirstEmptyChildLink = function($parent) {
        // Find immediate children with empty links
        let $emptyChildLinks = $parent.next('.usa-accordion__heading')
          .next('.usa-accordion__content')
          .find('> .usa-sidenav__sublist > li.usa-sidenav__item > a.sidenav-link')
          .filter(function() {
            return $(this).attr('href') === '' || $(this).attr('href') === '#';
          });

        // If found, expand the first one
        if ($emptyChildLinks.length) {
          openAccordion($emptyChildLinks.first());
        }
      };

      // Function to check if there are any active links in sublists
      let hasActiveSublinks = function() {
        // Check for usa-current class in sublists (excluding the top-level link)
        return $('.usa-sidenav__sublist .usa-current', context).length > 0;
      };

      // Check if any link is active, expand the menu under it.
      if ($($currentLink).length) {
        $($currentLink).each(function () {
          openAccordion(this);

          // If this is the top-level link with usa-current class
          const isTopLevel = $(this).parent('li.usa-sidenav__item').parent('ul.usa-sidenav').length > 0;

          // If it's the top-level link and there are no active sublinks
          if (isTopLevel && !hasActiveSublinks()) {
            expandFirstEmptyChildLink($(this));
          }
          else if (!isTopLevel) {
            // For non-top-level active links, find and expand their parent section
            let $parentSection = $(this).closest('.usa-sidenav__sublist');
            if ($parentSection.length) {
              // Find the parent link for this section
              let $parentLink = $parentSection.parent('.usa-accordion__content')
                .prev('.usa-accordion__heading')
                .prev('a.sidenav-link');

              // If the parent link exists and is empty, open its accordion
              if ($parentLink.length && ($parentLink.attr('href') === '' || $parentLink.attr('href') === '#')) {
                openAccordion($parentLink);
              }
            }
          }
        });
      } else {
        // If no active link is selected, expand the first empty nested link
        let $emptyNestedLinks = $('.usa-sidenav__sublist > li.usa-sidenav__item > a.sidenav-link', context).filter(function() {
          return $(this).attr('href') === '' || $(this).attr('href') === '#';
        });

        if ($emptyNestedLinks.length) {
          openAccordion($emptyNestedLinks.first());
        }
      }

      // Check if the topmost menu level has only one link and remove the accordion heading if present
      if ($sidenav.length) {
        // Get the top level list items
        let $topLevelItems = $sidenav.children('li.usa-sidenav__item');

        // If there's only one top level item
        if ($topLevelItems.length === 1) {
          let $topLink = $topLevelItems.children('a.sidenav-link');
          let $accordionHeading = $topLink.siblings('div.usa-accordion__heading');

          // If the link has a sibling accordion heading, remove it
          if ($accordionHeading.length) {
            $accordionHeading.remove();
          }
        }
      }

    },
  };

})(jQuery, Drupal);
