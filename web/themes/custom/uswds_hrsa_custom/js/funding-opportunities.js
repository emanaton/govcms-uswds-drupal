(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.fundingOpportunities = {
    attach: function (context) {
      /*
      Function to toggle the height of the eligibility text.
      Will be attached to the created <a> toggle below.
       */
      function hrsaToggleEligibility(e) {
        e.preventDefault();
        $(e.target).closest('article').toggleClass('fo-eligibility-open');
      }

      var fundingOpportunities = context.querySelectorAll('.funding-opportunity');
      /*
       * we're showing 3 lines of text, times 1.5 for standard line height, times the current computed font-size
       * computing this number led to issues, so the rendered size of 3 lines is 81px
       * without hardcoding the number, the calculations would run before fonts loaded
       */
      var threeTextLines = 81;
      window.console.log(threeTextLines);
      for (const el of fundingOpportunities) {
        // for each of the funding opportunity teasers...
        var eligibility = el.querySelector('.funding-opportunity__eligibility');
        if (eligibility && eligibility.offsetHeight > threeTextLines) {
          eligibility.classList.add('fo-eligibility-height-restrict');
          eligibility.insertAdjacentHTML(
            'afterend',
            '<a href="#" class="fo-eligibility-toggle">Show <span class="fo-eligibility-toggle-more">More</span><span class="fo-eligibility-toggle-less">Less</span> Eligibility Info</a>',
          );
          el.querySelector('.fo-eligibility-toggle').addEventListener('click', hrsaToggleEligibility)
        }
      }
    }
  }

})(jQuery, Drupal);
