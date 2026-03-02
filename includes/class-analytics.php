<?php
/**
 * Analytics tracking class
 */

if (!defined('ABSPATH')) {
    exit;
}

class TLS_Web_Push_Analytics {
    
    /**
     * Track when opt-in prompt is presented to a user
     */
    public static function track_opt_in_presented() {
        self::track_event('opt_in_presented');
    }
    
    /**
     * Track when user accepts opt-in
     */
    public static function track_opt_in_accepted() {
        self::track_event('opt_in_accepted');
    }
    
    /**
     * Track when user declines opt-in
     */
    public static function track_opt_in_declined() {
        self::track_event('opt_in_declined');
    }
    
    /**
     * Track when a notification is sent
     */
    public static function track_notification_sent($notification_id, $subscription_id = null) {
        self::track_event('notification_sent', $notification_id, $subscription_id);
    }
    
    /**
     * Track when a notification is clicked
     */
    public static function track_notification_click($notification_id) {
        global $wpdb;
        
        // Track the event
        self::track_event('notification_clicked', $notification_id);
        
        // Update notification click count
        $notifications_table = $wpdb->prefix . 'tls_push_notifications';
        $wpdb->query($wpdb->prepare(
            "UPDATE $notifications_table SET click_count = click_count + 1 WHERE id = %d",
            $notification_id
        ));
    }
    
    /**
     * Generic event tracking
     */
    private static function track_event($event_type, $notification_id = null, $subscription_id = null, $event_data = null) {
        global $wpdb;
        
        $analytics_table = $wpdb->prefix . 'tls_push_analytics';
        
        $wpdb->insert(
            $analytics_table,
            array(
                'event_type' => $event_type,
                'notification_id' => $notification_id,
                'subscription_id' => $subscription_id,
                'event_data' => $event_data ? json_encode($event_data) : null,
                'created_at' => current_time('mysql')
            ),
            array('%s', '%d', '%d', '%s', '%s')
        );
    }
    
    /**
     * Get opt-in statistics
     */
    public static function get_opt_in_stats($days = 30) {
        global $wpdb;
        
        $analytics_table = $wpdb->prefix . 'tls_push_analytics';
        $date_from = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        $presented = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $analytics_table WHERE event_type = 'opt_in_presented' AND created_at >= %s",
            $date_from
        ));
        
        $accepted = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $analytics_table WHERE event_type = 'opt_in_accepted' AND created_at >= %s",
            $date_from
        ));
        
        $declined = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $analytics_table WHERE event_type = 'opt_in_declined' AND created_at >= %s",
            $date_from
        ));
        
        $conversion_rate = $presented > 0 ? ($accepted / $presented) * 100 : 0;
        
        return array(
            'presented' => intval($presented),
            'accepted' => intval($accepted),
            'declined' => intval($declined),
            'conversion_rate' => round($conversion_rate, 2)
        );
    }
    
    /**
     * Get notification statistics
     */
    public static function get_notification_stats($notification_id = null) {
        global $wpdb;
        
        $notifications_table = $wpdb->prefix . 'tls_push_notifications';
        
        if ($notification_id) {
            $stats = $wpdb->get_row($wpdb->prepare(
                "SELECT sent_count, failed_count, click_count FROM $notifications_table WHERE id = %d",
                $notification_id
            ), ARRAY_A);
            
            if ($stats) {
                $click_through_rate = $stats['sent_count'] > 0 
                    ? ($stats['click_count'] / $stats['sent_count']) * 100 
                    : 0;
                
                $stats['click_through_rate'] = round($click_through_rate, 2);
            }
            
            return $stats;
        }
        
        // Get overall stats
        $total_sent = $wpdb->get_var("SELECT SUM(sent_count) FROM $notifications_table");
        $total_clicks = $wpdb->get_var("SELECT SUM(click_count) FROM $notifications_table");
        $total_failed = $wpdb->get_var("SELECT SUM(failed_count) FROM $notifications_table");
        
        $click_through_rate = $total_sent > 0 ? ($total_clicks / $total_sent) * 100 : 0;
        
        return array(
            'total_sent' => intval($total_sent),
            'total_clicks' => intval($total_clicks),
            'total_failed' => intval($total_failed),
            'click_through_rate' => round($click_through_rate, 2)
        );
    }
    
    /**
     * Get analytics by date range
     */
    public static function get_analytics_by_date($days = 7) {
        global $wpdb;
        
        $analytics_table = $wpdb->prefix . 'tls_push_analytics';
        $date_from = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                DATE(created_at) as date,
                event_type,
                COUNT(*) as count
            FROM $analytics_table 
            WHERE created_at >= %s
            GROUP BY DATE(created_at), event_type
            ORDER BY date DESC",
            $date_from
        ), ARRAY_A);
        
        return $results;
    }
    
    /**
     * Get top performing notifications
     */
    public static function get_top_notifications($limit = 10) {
        global $wpdb;
        
        $notifications_table = $wpdb->prefix . 'tls_push_notifications';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                id,
                title,
                sent_count,
                click_count,
                CASE 
                    WHEN sent_count > 0 THEN ROUND((click_count / sent_count) * 100, 2)
                    ELSE 0 
                END as ctr,
                created_at
            FROM $notifications_table 
            WHERE sent_count > 0
            ORDER BY click_count DESC
            LIMIT %d",
            $limit
        ), ARRAY_A);
    }
}
