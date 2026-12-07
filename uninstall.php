<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package AlmsPlugin
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

delete_option('awp_settings');
delete_site_option('awp_settings');
