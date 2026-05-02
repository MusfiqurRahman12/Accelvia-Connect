<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * @link       https://wordpress.org/plugins/accelvia-connect-floating-cta/
 * @since      1.0.0
 *
 * @package    Accelvia_Connect
 */

// If uninstall not called from WordPress, then exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$accelvia_connect_option_name = 'accelvia_connect_buttons';

// Delete options from the database
delete_option($accelvia_connect_option_name);

// For site options in Multisite
delete_site_option($accelvia_connect_option_name);

// Clean up support system data
delete_option('accelvia_connect_support_settings');
delete_option('accelvia_support_db_version');
delete_site_option('accelvia_connect_support_settings');
delete_site_option('accelvia_support_db_version');

// Drop support tables
global $wpdb;
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}accelvia_support_messages");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}accelvia_support_sessions");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}accelvia_support_agents");

// Remove scheduled cron
wp_clear_scheduled_hook('accelvia_support_daily_cleanup');

// Delete uploaded support media
$upload_dir = wp_upload_dir();
$support_dir = $upload_dir['basedir'] . '/accelvia-support';
if (is_dir($support_dir)) {
    $files = glob($support_dir . '/*');
    if ($files) {
        foreach ($files as $file) {
            if (is_file($file)) {
                wp_delete_file($file);
            }
        }
    }
    rmdir($support_dir);
}
