(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.resourceFormSumitOnSort = {
    attach: function (context) {
      $('[data-drupal-selector="edit-sort"]', context).on('change', function() {
        var $form = $(this).closest('form');
        $form.find('input[type=submit]').not('[data-drupal-selector="edit-reset"]').click();
      });
    }
  }

})(jQuery, Drupal);
