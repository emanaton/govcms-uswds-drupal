(function (Drupal, drupalSettings) {
  Drupal.behaviors.hrsaPinnedTweet = {
    attach: function (context, settings) {

      // Find all elements with the class 'hrsa-pinned-tweet'
      let tweetDivs = document.querySelectorAll('.hrsa-pinned-tweet');

      tweetDivs.forEach(function(tweetDiv) {
        // Get the tweet ID from the data-tweet-id attribute
        let tweetId = tweetDiv.getAttribute('block_tweet_id');
        if (!tweetId) {
          // Fallback to the tweetId from drupalSettings if the data attribute is empty
          tweetId = drupalSettings.hrsaPinnedTweet.tweetId;
        }
        if (tweetId && tweetDiv) {
          tweetDiv.classList.add('hide-border'); // Add the hide-border class
          // Inject the Twitter blockquote HTML into the div
          tweetDiv.innerHTML = `<blockquote class="twitter-tweet" data-theme="light">
            <a href="https://twitter.com/user/status/${tweetId}"></a></blockquote>`;
          console.log("Injected blockquote into tweetDiv."); // Debug: Blockquote injected

          // Ensure the Twitter widget script is loaded
          if (typeof twttr === 'undefined') {
            let script = document.createElement('script');
            script.src = 'https://platform.twitter.com/widgets.js';
            script.onload = function() {
              twttr.widgets.load();
            };
            document.head.appendChild(script);
          } else {
            // If the script is already loaded, just reload the tweet embedding
            twttr.widgets.load();
          }
        }
      });
    }
  };
})(Drupal, drupalSettings);
