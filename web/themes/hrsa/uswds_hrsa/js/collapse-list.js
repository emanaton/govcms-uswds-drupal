(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.faq = {
    attach: function (context) {

      $('.js-collapse-list').each(function(){
        if (!$(this).is('.js-processed')) {
          $(this).find('ul').each(function(){
            var items = $(this).find('> li');
            var button = $('<a href="#">[+] Show More Names</a>');
            if (items.length > 7) {
              items.each(function(i){
                if (i > 6) {
                  $(this).addClass('hidden');
                }
              });
              $(this).after(button);
              button.click(function(e){
                if (items.hasClass('hidden')) {
                  items.removeClass('hidden');
                  $(this).text('[-] Show Fewer Names');
                } else {
                  items.each(function(i){
                    if (i > 6) {
                      $(this).addClass('hidden');
                    }
                  });
                  $(this).text('[+] Show More Names');
                }
                e.preventDefault();
              });
            }
          });
        }
      }).addClass('js-processed');

    }
  }


})(jQuery, Drupal);
