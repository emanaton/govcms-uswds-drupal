// Adds and removes the usa-js-loading class required by the USWDS.
// This script is used in lieu of uswds-init.js from the USWDS because
// that script frequently removes the class too early in Drupal.
(function uwdsExtendInit () {
  "use strict";

  document.documentElement.classList.add('usa-js-loading');
  window.addEventListener("load", function() {
    document.documentElement.classList.remove('usa-js-loading');
  });

}());
