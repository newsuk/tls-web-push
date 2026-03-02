<?php
/**
 * Database management class
 */

if (!defined('ABSPATH')) {
    exit;
}

class TLS_Web_Push_Database {
    
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Subscriptions table
        $subscriptions_table = $wpdb->prefix . 'tls_push_subscriptions';
        $sql_subscriptions = "CREATE TABLE IF NOT EXISTS $subscriptions_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            endpoint text NOT NULL,
            auth_key varchar(255) NOT NULL,
            p256dh_key varchar(255) NOT NULL,
            user_agent text,
            ip_address varchar(45),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY endpoint_index (endpoint(191))
        ) $charset_collate;";
        
        // Notifications table
        $notifications_table = $wpdb->prefix . 'tls_push_notifications';
        $sql_notifications = "CREATE TABLE IF NOT EXISTS $notifications_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            message text NOT NULL,
            url text,
            icon text,
            sent_count int(11) DEFAULT 0,
            failed_count int(11) DEFAULT 0,
            click_count int(11) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Analytics table
        $analytics_table = $wpdb->prefix . 'tls_push_analytics';
        $sql_analytics = "CREATE TABLE IF NOT EXISTS $analytics_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            event_type varchar(50) NOT NULL,
            notification_id bigint(20) DEFAULT NULL,
            subscription_id bigint(20) DEFAULT NULL,
            event_data text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY event_type_index (event_type),
            KEY notification_id_index (notification_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_subscriptions);
        dbDelta($sql_notifications);
        dbDelta($sql_analytics);
    }
    
    public static function get_total_subscriptions() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'tls_push_subscriptions';
        return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    }
    
    public static function get_all_subscriptions() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'tls_push_subscriptions';
        return $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    }
    
    public static function get_recent_notifications($limit = 10) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'tls_push_notifications';
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d",
            $limit
        ));
    }
}
