<?php

namespace Drupal\hrsa_pinned_tweet;

use Drupal\Core\Config\ConfigFactoryInterface;
use GuzzleHttp\Client;

/**
 * Class HrsaPinnedTweetManager.  To Be implemented when we get the Twitter API.
 */
class HrsaPinnedTweetManager {

  protected $configFactory;

  public function __construct(ConfigFactoryInterface $config_factory) {
    $this->configFactory = $config_factory;
  }

  /**
   * Fetches the latest pinned tweet ID and stores it in config.
   */
  public function updatePinnedTweet() {
    $config = $this->configFactory->getEditable('hrsa_pinned_tweet.settings');
    $client = new Client();

    // Replace with the actual Twitter API endpoint and authentication details.
    $response = $client->request('GET', 'https://api.twitter.com/2/tweets', [
      'query' => [
        'screen_name' => 'your_twitter_username',
        'tweet_mode' => 'extended',
      ],
      'headers' => [
        'Authorization' => 'Bearer YOUR_ACCESS_TOKEN',
      ],
    ]);

    $data = json_decode($response->getBody(), TRUE);
    $latest_pinned_tweet_id = $data['data'][0]['id'];

    $config->set('pinned_tweet_id', $latest_pinned_tweet_id)->save();
  }

  /**
   * Retrieves the stored pinned tweet ID from config.
   */
  public function getPinnedTweetId() {
    return $this->configFactory->get('hrsa_pinned_tweet.settings')->get('pinned_tweet_id');
    // Hardcoded tweet ID
   // return '1822011251154628692';
  }
}
