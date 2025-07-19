<?php
// @codingStandardsIgnoreFile

$settings['trusted_host_patterns'][] = '^prod-hrsagov\.cloud\.hhs\.gov$';
$settings['trusted_host_patterns'][] = '^www\.hrsa\.gov$';
$settings['trusted_host_patterns'][] = '^akaprod-www\.hrsa\.gov$';

// Configure environment indicator.
$config['environment_indicator.indicator']['bg_color'] = 'rgb(125, 0, 0)';
$config['environment_indicator.indicator']['name'] = 'prod';

# Use environment-specific config_split if available.
$settings['config_sync_directory'] = '../config/sync';
$config['config_split.config_split.local']['status'] = FALSE;
$config['config_split.config_split.dev']['status'] = FALSE;
$config['config_split.config_split.prod']['status'] = TRUE;
$config['config_split.config_split.iqconfig']['status'] = FALSE;

# Patched core (see pathces folder) to allow alternate location to store assets such as js and css for migration from D7 to D9
$settings['file_assets_path'] = 'sites/default/files/assets';
