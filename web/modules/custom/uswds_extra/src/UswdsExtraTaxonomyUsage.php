<?php

namespace Drupal\uswds_extra;

use Drupal\Core\Config\ConfigFactory;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Entity\EntityTypeBundleInfoInterface;

class UswdsExtraTaxonomyUsage {

  /**
   * The uswds_extra configuration.
   */
  protected $config;
  /**
   * Configuration Factory.
   *
   * @var \Drupal\Core\Config\ConfigFactory
   */
  protected $configFactory;

  /**
   * Constructor.
   *
   * @param \Drupal\Core\Config\ConfigFactory $config_factory
   */
  public function __construct(ConfigFactory $configFactory) {
    $this->configFactory = $configFactory;
    $this->config = \Drupal::configFactory()->get('uswds_extra.taxonomy_usage');
  }

  public function getEntityStructure() {
    $entity_types_list = [];
    foreach (\Drupal::entityTypeManager()->getDefinitions() as $entity_name => $entity_definition) {
      $entity_types_list[$entity_name] = (string) $entity_definition->getLabel();
      echo '';
    }
    echo '';
  }

  public function getEntityTypes() {
    static $entity_types_list = FALSE;

    if (FALSE === $entity_types_list) {
      $entity_types_list = [];
      foreach (\Drupal::entityTypeManager()->getDefinitions() as $entity_name => $entity_definition) {
        $entity_types_list[$entity_name] = ((string) $entity_definition->getLabel()) . ' (' . $entity_name . ')';
      }

      asort($entity_types_list);
    }

    return $entity_types_list;
  }

  public function getBundles($entity_type) {
    static $bundle_list = [];

    if (!array_key_exists($entity_type, $bundle_list)) {
      $bundle_list[$entity_type] = [];
      foreach (\Drupal::service('entity_type.bundle.info')->getBundleInfo($entity_type) as $bundle_name => $bundle_definition) {
        $bundle_list[$entity_type][$bundle_name] = ((string) $bundle_definition['label']) . ' (' . $bundle_name . ')';
      }

      asort($bundle_list[$entity_type]);
    }

    return $bundle_list[$entity_type];
  }
}

