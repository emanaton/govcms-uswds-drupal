(function ($, Drupal, drupalSettings) {

  'use strict';

  function PRB_Popup(value) {
    $("#js-content-map")
      .html(value.popup)
      .dialog({
        modal: true,
        title: value.title,
        resizable: false,
      })
      //.css({"height":"250px", "overflow":"auto"})
      .next(".ui-widget-overlay")
      .css("background", "rgba(0,0,0,.9)");
    $('.ui-widget-overlay').bind('click', function () {
      $("#js-content-map").dialog('close');
      $('.ui-widget-overlay').unbind();
    })
  }

  function checkOthers(el, others) {
    //Loop through all buttons and adding attributes.
    for (var i = 0; i < others.length; i++) {
      if (others[i] != el) {
        if (($(others[i]).attr('aria-expanded')) == 'true') {
          $(others[i]).attr('aria-expanded', 'false');

          var content_id = $(others[i]).attr('aria-controls');
          //Target accordion content id for non-clicked elements.
          $('div#' + content_id).attr('aria-hidden', 'true');
          $('div#' + content_id).hide();
          $(others[i]).find(".toggle-icon").text("+");
        }
      }
    }
  };

  Drupal.behaviors.image_map = {
    attach: function (context, settings) {

      // the drupalSettings.uswds_extend.image_map object is an array keyed by
      // paragraph ID, which has an array keyed by IDs to target and the content
      // of the popup. e.g.:
      // {
      //     "2056": {
      //         "icon-1": {
      //             "id": "icon-1",
      //             "icon": "<?xml version=\"1.0\" encoding=\"UTF-8\" ?><svg id=\"Icons\"  width=\"60\" height=\"60\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" viewBox=\"0 0 138.72 138.96\"><defs><style>.cls-1{fill:#036;}.cls-2{fill:#fff;}.cls-3{fill:#eca421;filter:url(#drop-shadow-1);}</style><filter id=\"drop-shadow-1\" filterUnits=\"userSpaceOnUse\"><feOffset dx=\"7\" dy=\"7\"/><feGaussianBlur result=\"blur\" stdDeviation=\"5\"/><feFlood flood-color=\"#000\" flood-opacity=\".2\"/><feComposite in2=\"blur\" operator=\"in\"/><feComposite in=\"SourceGraphic\"/></filter></defs><ellipse class=\"cls-3\" cx=\"62.4\" cy=\"62.54\" rx=\"49.31\" ry=\"49.35\"/><path class=\"cls-2\" d=\"m60.89,46.53l-22.59,17.14,24.12,24.12,24.06-24.06s-7.64-20.49-7.94-21.26l-17.64,4.06Zm17.64,21.03\"/><path class=\"cls-1\" d=\"m86.24,41.9c-2.92-2.92-6.89-4.57-11.03-4.57s-8.1,1.64-11.03,4.57l-1.77,1.77-1.8-1.8c-6.06-6.06-15.87-6.1-21.97-.08-6.1,6.01-6.21,15.82-.24,21.97h23.86c.83,0,1.57.51,1.87,1.28l.67,1.73,7.2-18.6c.3-.77,1.04-1.28,1.87-1.28s1.57.51,1.87,1.28l6.04,15.59h4.65c5.91-6.11,5.83-15.84-.18-21.86h0Zm0,0\"/><path class=\"cls-1\" d=\"m78.53,66.48l-4.67-12.05-7.2,18.6c-.3.77-1.04,1.28-1.87,1.28s-1.57-.51-1.87-1.28l-2.04-5.27h-18.5l20.02,20.02,20.02-20.02h-2.04c-.83,0-1.57-.51-1.87-1.28h0Zm0,0\"/></svg>",
      //             "title": "Title 1",
      //             "popup": "<p>Exercitationem diam mollis adipisci, quia cubilia dolores etiam minim, cubilia, dignissim proident, adipisicing ullam pharetra assumenda tristique cum, litora nibh convallis orci tempus mattis, wisi nullam vivamus accumsan tortor, aute. Eleifend voluptatum! Consequatur quidem, lacinia, mauris morbi corrupti. Quas itaque beatae ab anim varius montes, facilis, ultrices imperdiet! Morbi deleniti corporis ligula lorem anim cupiditate donec. Interdum iusto magnis illum, purus leo massa voluptatum? Donec. Doloremque possimus illum ex vitae, maecenas laudantium ultricies urna ex at? Mollis perspiciatis. Litora excepturi, malesuada, nostra tellus repudiandae, enim nascetur? Voluptates maxime, ullamcorper officiis, molestias sapiente tristique ex elit elementum, interdum nibh quibusdam orci.</p>\r\n"
      //         },
      //         "icon-4": {
      //             "id": "icon-4",
      //             "icon": "<?xml version=\"1.0\" encoding=\"UTF-8\"?><svg id=\"Icons\" width=\"60\" height=\"60\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" viewBox=\"0 0 138.72 138.96\"><defs><style>.cls-1{fill:#036;}.cls-2{fill:#fff;}.cls-3{fill:#eca421;filter:url(#drop-shadow-1);}</style><filter id=\"drop-shadow-1\" filterUnits=\"userSpaceOnUse\"><feOffset dx=\"7\" dy=\"7\"/><feGaussianBlur result=\"blur\" stdDeviation=\"5\"/><feFlood flood-color=\"#000\" flood-opacity=\".2\"/><feComposite in2=\"blur\" operator=\"in\"/><feComposite in=\"SourceGraphic\"/></filter></defs><ellipse class=\"cls-3\" cx=\"62.4\" cy=\"62.46\" rx=\"49.31\" ry=\"49.35\"/><ellipse class=\"cls-2\" cx=\"62.51\" cy=\"61.87\" rx=\"23.28\" ry=\"23.23\"/><g id=\"MEDICAL\"><circle class=\"cls-1\" cx=\"73.59\" cy=\"73.83\" r=\"2.41\"/><path class=\"cls-1\" d=\"m91.92,66.98c0-3.44-1.53-6.7-4.19-8.89-.37-2.17-1.02-4.28-1.93-6.28,2.6-2.08,3.03-5.88.95-8.48-2.05-2.57-5.79-3.02-8.39-1.02-1.81-1.43-3.8-2.62-5.92-3.52-3.14-5.54-10.17-7.49-15.71-4.35-1.2.68-2.27,1.57-3.16,2.63-2.6-2.09-6.4-1.67-8.49.93-1.42,1.77-1.73,4.18-.8,6.25-1.36,1.35-2.56,2.85-3.58,4.46-.17-.01-.33-.02-.5-.02-4.04,0-7.32,3.28-7.32,7.32,0,2.68,1.47,5.15,3.83,6.43v.03c0,5.97,2.07,11.76,5.88,16.36-.08.54-.11,1.09-.12,1.63,0,6.37,5.17,11.53,11.53,11.53,3.27,0,6.38-1.39,8.56-3.81,4.71-.02,9.32-1.34,13.32-3.82,2.22,2.49,6.04,2.7,8.53.48,2.14-1.92,2.64-5.08,1.19-7.56,3.88-1.96,6.32-5.94,6.32-10.29h0Zm-43.55-19.17c.6-.66,1.62-.71,2.28-.12,1.05.94,2.66.85,3.6-.2.58-.65.79-1.55.55-2.39-.26-.85.22-1.75,1.08-2.01.85-.26,1.75.22,2.01,1.08,0,.02.01.04.02.06.87,3.07-.91,6.26-3.98,7.14-.42.12-.84.19-1.28.21-.1,0-.21,0-.31,0-1.43,0-2.8-.53-3.86-1.48-.66-.6-.71-1.62-.12-2.28,0,0,0,0,0,0h0Zm5.3,29.82c-5.39,0-9.77-4.37-9.77-9.76,0-5.39,4.37-9.77,9.76-9.77,5.39,0,9.77,4.37,9.77,9.76h0c0,5.39-4.37,9.76-9.76,9.77h0Zm19.91,1.83c-3.11,0-5.64-2.52-5.64-5.64,0-3.11,2.52-5.64,5.64-5.64,3.11,0,5.64,2.52,5.64,5.64h0c0,3.11-2.52,5.63-5.63,5.64h0Zm-1.23-18.55c-3.92,0-7.11-3.18-7.11-7.1s3.18-7.11,7.1-7.11c3.92,0,7.11,3.18,7.11,7.1h0c0,3.92-3.18,7.1-7.1,7.11Z\"/><circle class=\"cls-1\" cx=\"72.36\" cy=\"53.8\" r=\"3.88\"/><circle class=\"cls-1\" cx=\"53.68\" cy=\"67.87\" r=\"6.54\"/></g></svg>",
      //             "title": "Title 4",
      //             "popup": "<p>Exercitationem diam mollis adipisci, quia cubilia dolores etiam minim, cubilia, dignissim proident, adipisicing ullam pharetra assumenda tristique cum, litora nibh convallis orci tempus mattis, wisi nullam vivamus accumsan tortor, aute. Eleifend voluptatum! Consequatur quidem, lacinia, mauris morbi corrupti. Quas itaque beatae ab anim varius montes, facilis, ultrices imperdiet! Morbi deleniti corporis ligula lorem anim cupiditate donec. Interdum iusto magnis illum, purus leo massa voluptatum? Donec. Doloremque possimus illum ex vitae, maecenas laudantium ultricies urna ex at? Mollis perspiciatis. Litora excepturi, malesuada, nostra tellus repudiandae, enim nascetur? Voluptates maxime, ullamcorper officiis, molestias sapiente tristique ex elit elementum, interdum nibh quibusdam orci.</p>\r\n"
      //         }
      //     }
      // }

      once('image_map', 'html', context).forEach(function (element) {

        //Target specific map id.
        $("div[map_id]", context).each(function (i, el) {

          var accordionButtons = $(el).find(".usa-accordion-.usa-accordion__button");
          var modalButtons = $(el).find("svg.uswds-extend-graphic #Icons > g.icon");

          //Overlay modals for desktop view.
          var map_id = $(el).attr('map_id');
          if (drupalSettings.uswds_extend.image_map.hasOwnProperty(map_id)) {
            var keys = Object.keys(drupalSettings.uswds_extend.image_map[map_id]);
            $(keys).each(function (j, id) {
              //set id and tabindex values for SVG icons
              $(modalButtons[j]).attr('id', id).attr('tabindex', '0');

              $('#' + id + ' .yellow-icon').hover(
                function () {
                  $(this).css("fill-opacity", 0);
                }, function () {
                  $(this).css("fill-opacity", 100);
                }
              );

              $('#' + id).click(function (e) {
                PRB_Popup(drupalSettings.uswds_extend.image_map[map_id][id]);
              });

              $('#' + id).on('keypress', function (e) {
                var keycode = (e.keyCode ? e.keyCode : e.which);
                if (keycode == 13) {  // the enter key code
                  PRB_Popup(drupalSettings.uswds_extend.image_map[map_id][id]);
                  return false;
                }
              });
            });
          }

          //Accordion for mobile view.
          accordionButtons.on('click', function (e) {
            var control = $(this);
            var accordionContent = control.attr('aria-controls');

            checkOthers(control[0], accordionButtons);
            //Check buttons that have aria-expanded
            var isAriaExp = control.attr('aria-expanded');
            var newAriaExp = (isAriaExp == "false") ? "true" : "false";
            control.attr('aria-expanded', newAriaExp);

            //Check content that has aria-hidden
            var isAriaHid = $('div#' + accordionContent).attr('aria-hidden');
            if (isAriaHid == "true") {
              $('div#' + accordionContent).attr('aria-hidden', "false");
              $('div#' + accordionContent).show();
              control.find(".toggle-icon").text("–");
            } else {
              $('div#' + accordionContent).attr('aria-hidden', "true");
              $('div#' + accordionContent).hide();
              control.find(".toggle-icon").text("+");
            }
          });

        });
      });
    }
  }

})(jQuery, Drupal, drupalSettings);
