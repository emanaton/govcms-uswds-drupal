(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.uswdsExtendStickyMenu = {
    attach: function (context) {
      // This function shows the sticky menu on the NMMHH pages
      // when scrolling down past the hero section and adds a blur effect to
      // content sections when the header is on top of those areas on the NMMHH
      // landing page. For the internal pages, the blur effect is applied to the
      // sticky menu when scrolling down past the sticky menu itself.
      var stickyMenu = $('.uswds-extend-sticky-menu-block', context); // The sticky menu in the header section
      var heroSection = $('.usa-hero__buttons', context);
      var content = $('body', context);
      // The sticky menu in the content section
      var stickyMenuInternalPage = $('.paragraph--type--block-reference .uswds-extend-sticky-menu-block', context);
      var internalPageContainer = stickyMenuInternalPage.closest('.paragraph--type--block-reference');
      var initialWidthAdded = false; // Track whether initial width addition has been done
      // Store original width of sticky menu in the content section
      var originalWidth = stickyMenuInternalPage.outerWidth();

      $(window).scroll(function () {
        // Add sticky class to sticky menu when scrolled past hero section
        if (heroSection.length && heroSection.offset()) {
          if ($(window).scrollTop() >= heroSection.offset().top) {
            addStickyMenu(stickyMenu);
          } else {
            stickyMenu.removeClass('sticky').addClass('hidden');
            content.find('.blur-background').remove();
          }
        }
        // If the scroll position is past the internal page sticky menu, add sticky class to the sticky menu
        if (stickyMenuInternalPage.length && internalPageContainer.length && internalPageContainer.offset()) {
          if ($(window).scrollTop() >= internalPageContainer.offset().top) {
            addStickyMenu(stickyMenuInternalPage);

            // If on the internal page and initial width addition hasn't been done yet
            if (internalPageContainer.length && !initialWidthAdded) {
              // Add the sticky menu width when not sticky to the current width
              var notStickyWidth = originalWidth;
              stickyMenuInternalPage.css('width', notStickyWidth + 'px');
              initialWidthAdded = true; // Mark initial width addition as done
            }

          } else {
            // Reset the not sticky width to the original width.
            resetStickyMenuWidth(stickyMenuInternalPage);
            stickyMenuInternalPage.removeClass('sticky');
            content.find('.blur-background').remove();
          }
        }
      });

      $(window).resize(function () {
        resetStickyMenuWidth(stickyMenuInternalPage);
        if (stickyMenuInternalPage.hasClass('sticky')) {
          addStickyMenu(stickyMenuInternalPage);
        }
      });

      function addStickyMenu(menu) {
        menu.addClass('sticky').removeClass('hidden');
        // Get the outer height of the sticky menu
        var stickyMenuHeight = menu.outerHeight();

        // Check if the blur background is not already added; otherwise, add it
        if (!content.find('.blur-background').length) {
          content.prepend(
            '<div class="blur-background" style="height: ' +
            stickyMenuHeight +
            'px"></div>'
          );
        }
      };

      function resetStickyMenuWidth(menu) {
        menu.css('width', originalWidth + 'px'); // Apply original width
      }
    },
  };

})(jQuery, Drupal);
