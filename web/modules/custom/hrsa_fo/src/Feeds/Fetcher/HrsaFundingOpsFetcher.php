<?php

namespace Drupal\hrsa_fo\Feeds\Fetcher;

use Drupal\Core\Config\ImmutableConfig;
use Drupal\feeds\FeedInterface;
use Drupal\feeds\Plugin\Type\Fetcher\FetcherInterface;
use Drupal\feeds\Plugin\Type\PluginBase;
use Drupal\feeds\Result\RawFetcherResult;
use Drupal\feeds\StateInterface;

/**
 * Your Class Description.
 *
 * @FeedsFetcher(
 *   id = "hrsa_fo_feed_fetcher",
 *   title = @Translation("HRSA FO Feed Fetcher"),
 *   description = @Translation("Fetches Funding Opportunities"),
 * )
 */
class HrsaFundingOpsFetcher extends PluginBase implements FetcherInterface {

  /**
   * {@inheritdoc}
   */
  public function fetch(FeedInterface $feed, StateInterface $state) {
    $config = \Drupal::configFactory()->get('hrsa_fo.settings');

    $result = $this->yourHelperFunction($config);
    if ($result !== FALSE) {
      return new RawFetcherResult($result);
    }
    else {
      return new RawFetcherResult('');
    }
  }

  /**
   * Make the API queries to get the data the parser needs.
   *
   * @param ImmutableConfig $config
   *   Drupal Config object.
   *
   * @return string
   *   Returns an JSON encoded array of stdClass objects.
   */
  public function yourHelperFunction(ImmutableConfig $config) {
    /*
     * For my use case I did the following here.
     *
     * 1) Construct and make an API call.
     * 2) Process some data through a queue.
     * 3) Return a JSON encoded array for the parser to process.
     *
     * The fetch() function is expecting a string back.
     */
    $year = date('Y');

    /* @var \Drupal\hrsa_fo\HrsaEgisXmlClass $HrsaEgisXmlClass */
    $build_xml = \Drupal::service('hrsa_fo.manager')->fo_feeds_get_funding_cycles_xml();

    return $build_xml;
  }

}
