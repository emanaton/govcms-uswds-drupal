<?php

namespace Drupal\hrsa_custom\Menu;

use Drupal\Core\Cache\CacheBackendInterface;
use Drupal\Core\Cache\CacheTagsInvalidatorInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Menu\MenuTreeParameters;
use Drupal\Core\Menu\MenuTreeStorage;
use Psr\Log\LoggerInterface;

/**
 * Custom MenuTreeStorage implementation for HRSA.
 *
 * Class exists to overload loadTreeData to provide
 * enhanced logging for empty menu situations and to removing caching.
 */
class HrsaMenuTreeStorage extends MenuTreeStorage {

  /**
   * Language manager
   *
   * @var \Drupal\Core\Language\LanguageManagerInterface
   */
  protected $languageManager;

  /**
   * hrsa_custom logger
   *
   * @var \Psr\Log\LoggerInterface
   */
  protected $logger;

  /**
   * Constructs a new \Drupal\hrsa_custom\Menu\HrsaMenuTreeStorage.
   *
   * @param \Drupal\Core\Database\Connection $connection
   *   A Database connection to use for reading and writing configuration data.
   * @param \Drupal\Core\Cache\CacheBackendInterface $menu_cache_backend
   *   Cache backend instance for the extracted tree data.
   * @param \Drupal\Core\Cache\CacheTagsInvalidatorInterface $cache_tags_invalidator
   *   The cache tags invalidator.
   * @param string $table
   *   A database table name to store configuration data in.
   * @param \Drupal\Core\Language\LanguageManagerInterface $languageManager
   *   A language manager to retrieve current language info.
   * @param \Psr\Log\LoggerInterface $logger
   *   A hrsa_custom channel logger
   * @param array $options
   *   (optional) Any additional database connection options to use in queries.
   */
  public function __construct(
    Connection $connection,
    CacheBackendInterface $menu_cache_backend,
    CacheTagsInvalidatorInterface $cache_tags_invalidator,
    $table,
    LanguageManagerInterface $languageManager,
    LoggerInterface $logger,
    array $options = [],
  ) {
    parent::__construct($connection, $menu_cache_backend, $cache_tags_invalidator, $table, $options);

    $this->languageManager = $languageManager;
    $this->logger = $logger;
  }

  /**
   * Overrides parent function to remove caching behavior.
   *
   * {@inheritdoc}
   */
  public function loadTreeData($menu_name, MenuTreeParameters $parameters) {
    $links = $this->loadLinks($menu_name, $parameters);

    // Logs menu tree params when tree is empty
    if (empty($links)) {
      $this->logger->error("Empty menu: @lang @menu_name - @parameters", [
        '@menu_name' => $menu_name,
        '@parameters' => print_r($parameters, true),
        '@lang' => $this->languageManager->getCurrentLanguage()->getId(),
      ]);
    }

    $data['tree'] = $this->doBuildTreeData($links, $parameters->activeTrail, $parameters->minDepth);
    $data['definitions'] = [];
    $data['route_names'] = $this->collectRoutesAndDefinitions($data['tree'], $data['definitions']);
    // The definitions were already added to $this->definitions in
    // $this->doBuildTreeData()
    unset($data['definitions']);
    return $data;
  }
}
