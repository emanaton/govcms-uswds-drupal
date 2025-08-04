<?php

// If we're presently in a docker/lando context, then don't override anything.
if (getenv('HASH_SALT') && getenv('DB_DATABASE')) {
  return;
}

$databases = [];


// @codingStandardsIgnoreFile

assert_options(ASSERT_ACTIVE, TRUE);

$settings['trusted_host_patterns'][] = '^hrsa-www\.lndo\.site$';

// Configure environment indicator.
$config['environment_indicator.indicator']['bg_color'] = 'rgb(5, 85, 0)';
$config['environment_indicator.indicator']['name'] = 'dev';

//Enable local development services.
$settings['container_yamls'][] = DRUPAL_ROOT . '/sites/development.services.yml';

// Show errors on dev environments.
$config['system.logging']['error_level'] = 'verbose';

// Disable css- and js-aggregation:
$config['system.performance']['css']['preprocess'] = FALSE;
$config['system.performance']['js']['preprocess'] = FALSE;

// If you do not want to install test modules and themes, set the following to FALSE:
$settings['extension_discovery_scan_tests'] = TRUE;

$settings['rebuild_access'] = TRUE;
$settings['skip_permissions_hardening'] = TRUE;

# Use environment-specific config_split if available.
$settings['config_sync_directory'] = '../config/sync';
$config['config_split.config_split.local']['status'] = TRUE;
$config['config_split.config_split.dev']['status'] = FALSE;
$config['config_split.config_split.iqconfig']['status'] = FALSE;
$config['config_split.config_split.prod']['status'] = FALSE;

# Patched core (see pathces folder) to allow alternate location to store assets such as js and css for migration from D7 to D9
$settings['file_assets_path'] = 'sites/default/files/assets';

$settings['hash_salt'] = 'testbuild';

$settings['trusted_host_patterns'][] = '^govcms.local$';


$databases['default']['default'] = array (
  'database' => 'govcms',
  'username' => 'root',
  'password' => 'root',
  'prefix' => '',
  'host' => 'localhost',
  'port' => '3306',
  'namespace' => 'Drupal\Core\Database\Driver\mysql',
  'driver' => 'mysql',
);

ini_set('memory_limit','2048M');
error_reporting(E_ALL ^ E_DEPRECATED);
// error_reporting(E_NONE);
ini_set("display_errors", 1);
