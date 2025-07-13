(function ($, Drupal) {

  'use strict';
  // Normally we'd run the following using a drupal behavior call, but we need
  // this code to run after the extlink module's bahavior call. Running this at
  // Document Ready ensures that this code runs after that code.
  $(document).ready(function () {
    // This function searches for external links in the main content and extracts
    // the last word of external link text and combines it with an external icon
    // wrapped within a <span> to display together in the same line.
    var $externalLink = $('main a.ext');
    var newLinkText = [];
    $($externalLink).each(function () {
      var $this = $(this);
      var linkText = $this.text().trimEnd().replace(/\(link is external\)/g, '');
      var lastWord = linkText.split(' ').pop();
      var newLastwordWithIcon = '<span class="separated-last-word">'
        + lastWord
        + '<svg focusable="false" class="ext" role="img" aria-label="(link is external)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 40"><metadata><sfw xmlns="http://ns.adobe.com/SaveForWeb/1.0/"><slicesourcebounds y="-8160" x="-8165" width="16389" height="16384" bottomleftorigin="true"></slicesourcebounds><optimizationsettings><targetsettings targetsettingsid="0" fileformat="PNG24Format"><png24format transparency="true" filtered="false" interlaced="false" nomattecolor="false" mattecolor="#FFFFFF"></png24format></targetsettings></optimizationsettings></sfw></metadata><title>(link is external)</title><path d="M48 26c-1.1 0-2 0.9-2 2v26H10V18h26c1.1 0 2-0.9 2-2s-0.9-2-2-2H8c-1.1 0-2 0.9-2 2v40c0 1.1 0.9 2 2 2h40c1.1 0 2-0.9 2-2V28C50 26.9 49.1 26 48 26z"></path><path d="M56 6H44c-1.1 0-2 0.9-2 2s0.9 2 2 2h7.2L30.6 30.6c-0.8 0.8-0.8 2 0 2.8C31 33.8 31.5 34 32 34s1-0.2 1.4-0.6L54 12.8V20c0 1.1 0.9 2 2 2s2-0.9 2-2V8C58 6.9 57.1 6 56 6z"></path></svg></span>'
      var lastWordChar = lastWord.length;
      // If last word in the link text is less than 30 characters, separate the
      // last word with an external link.
      if ((lastWordChar < 30)) {
        newLinkText = linkText.split(' ');
        newLinkText.pop();
        newLinkText.push(newLastwordWithIcon);
        linkText = newLinkText.join(' ');
        if ($this.find('strong').length > 0 && $this.find('em').length > 0) {
          $this.html(linkText).wrap("<strong><em></em></strong>");
        }
        else if ($this.find('strong').length > 0) {
          $this.html(linkText).wrap("<strong></strong>");
        }
        else if ($this.find('em').length > 0) {
          $this.html(linkText).wrap("<em></em>");
        }
        else {
          $this.html(linkText);
        }
      }
    });
  });

})(jQuery, Drupal);
