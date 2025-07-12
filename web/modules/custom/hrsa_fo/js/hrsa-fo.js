/**
 * @file
 * Attaches behaviors for Drupal's active link marking.
 */

(function ($, Drupal) {

  // change the timezone of the given date object while respecting DST.
  function changeTimeZone(date, timeZone) {
    return new Date(
      date.toLocaleString('en-US', {
        timeZone,
      }),
    );
  }

  function closeFO($fo) {
    // change the class from open to closed, and change the name to
    // closed.
    $fo
      .removeClass('funding-opportunity__meta-status-icon--open')
      .addClass('funding-opportunity__meta-status-icon--closed')
      .siblings('.funding-opportunity__meta-value')
        .html('Closed');
    // Hide the Apply button.
    $fo
      .closest('.funding-opportunity__header')
        .find('.usa-button--green-cool')
          .hide();
  }

  /**
   * Close FOs that expire in the future.
   *
   * @type {Drupal~behavior}
   */
  Drupal.behaviors.hrsa_fo = {
    attach(context) {
      // Get all the FO's that are in an open status.
      var fos = once('hrsa_fo', '.funding-opportunity__meta-status-icon--open', context);

      if (fos.length) {
        fos.forEach(function (fo) {
          var timezone = 'America/New_York';
          var $fo = $(fo);
          // The "expires" value is the date in millisconds when this FO expires.
          var expires = parseInt($fo.attr('expires'));

          if (expires > 0) {
            // Get the user date converted to the EST timezone.
            var now = changeTimeZone(new Date(), timezone);
            // Get the expiration date in the EST timezone. Using the conversion tactic here in order to ensure that DST
            // is respected.
            var then = new Date(
              new Date(expires).toLocaleString(
                'en-US',
                {timeZone: timezone}
              )
            );
            var timeout = then.getTime() - now.getTime();
            // Only use timer if the FO expires some time in the future.
            if (timeout > 0) {
              // Timeout can only handle miliseconds up to what a 32 bit value
              // can hold, so no timout can be longer than about 596 hours. So,
              // this limits it to 40 hours worth of milliseconds, which is
              // fine, because if anyone has their browswer open THAT long, then
              // they get what they get! =oP
              if ((1000 * 60 * 60 * 40) > timeout) {
                setTimeout(function () {
                  closeFO($fo);
                }, timeout);
              }
            }
            else {
              // This $fo is marked as open even though its expiration time has
              // happened in the past. This happens when the underlying FO is
              // cached by drupal in an open state. It will eventually self
              // correct, but in the meantime, this will set it to closed.
              closeFO($fo);
            }
          }
        });
      }
    },
  };
})(jQuery, Drupal);
