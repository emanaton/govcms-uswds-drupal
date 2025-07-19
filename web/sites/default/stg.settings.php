<?php
// @codingStandardsIgnoreFile

$settings['trusted_host_patterns'][] = '^stg-hrsagov\.cloud\.hhs\.gov$';
$settings['trusted_host_patterns'][] = '^akastage-www\.hrsa\.gov$';
// see https://forumone.atlassian.net/browse/WWW9DEV-195 for details.
$settings['trusted_host_patterns'][] = '^akaprod-www\.hrsa\.gov$';

// Configure environment indicator.
$config['environment_indicator.indicator']['bg_color'] = 'rgb(10, 0, 125)';
$config['environment_indicator.indicator']['name'] = 'stg';

# Use environment-specific config_split if available.
$settings['config_sync_directory'] = '../config/sync';
$config['config_split.config_split.local']['status'] = FALSE;
$config['config_split.config_split.dev']['status'] = TRUE;
$config['config_split.config_split.prod']['status'] = FALSE;
$config['config_split.config_split.iqconfig']['status'] = FALSE;

# Patched core (see pathces folder) to allow alternate location to store assets such as js and css for migration from D7 to D9
$settings['file_assets_path'] = 'sites/default/files/assets';
