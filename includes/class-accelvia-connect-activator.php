<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fired during plugin activation to create support tables and schedule cleanup.
 */
class Accelvia_Connect_Activator
{

    /**
     * Run on plugin activation.
     */
    public static function activate()
    {
        self::create_tables();
        self::schedule_cleanup();
    }

    /**
     * Run on plugin deactivation.
     */
    public static function deactivate()
    {
        wp_clear_scheduled_hook('accelvia_support_daily_cleanup');
    }

    /**
     * Create custom database tables for the support system.
     */
    private static function create_tables()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sessions_table = $wpdb->prefix . 'accelvia_support_sessions';
        $messages_table = $wpdb->prefix . 'accelvia_support_messages';
        $agents_table   = $wpdb->prefix . 'accelvia_support_agents';

        $sql = "CREATE TABLE $sessions_table (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            session_token varchar(64) NOT NULL,
            magic_token varchar(64) NOT NULL,
            visitor_name varchar(100) NOT NULL DEFAULT '',
            visitor_email varchar(200) NOT NULL DEFAULT '',
            status varchar(20) NOT NULL DEFAULT 'open',
            assigned_agent_id bigint(20) UNSIGNED DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            PRIMARY KEY  (id),
            UNIQUE KEY session_token (session_token),
            UNIQUE KEY magic_token (magic_token),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;

        CREATE TABLE $messages_table (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            session_id bigint(20) UNSIGNED NOT NULL,
            sender_type varchar(20) NOT NULL DEFAULT 'visitor',
            agent_id bigint(20) UNSIGNED DEFAULT NULL,
            agent_name varchar(100) DEFAULT '',
            message_type varchar(20) NOT NULL DEFAULT 'text',
            content text NOT NULL,
            media_url varchar(500) DEFAULT '',
            created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            PRIMARY KEY  (id),
            KEY session_id (session_id),
            KEY created_at (created_at)
        ) $charset_collate;

        CREATE TABLE $agents_table (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            email varchar(200) NOT NULL,
            role varchar(20) NOT NULL DEFAULT 'agent',
            path_a_type varchar(50) DEFAULT '',
            path_a_config text,
            is_active tinyint(1) NOT NULL DEFAULT 1,
            created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        update_option('accelvia_support_db_version', '1.0.0');
    }

    /**
     * Schedule the daily cleanup cron event.
     */
    private static function schedule_cleanup()
    {
        if (!wp_next_scheduled('accelvia_support_daily_cleanup')) {
            wp_schedule_event(time(), 'daily', 'accelvia_support_daily_cleanup');
        }
    }
}
