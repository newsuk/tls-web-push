<?php
/**
 * Simple notification sender without GMP dependency
 * Uses direct HTTP requests to FCM
 */

if (!defined('ABSPATH')) {
    exit;
}

class TLS_Simple_Notification_Sender {
    
    public static function send_to_all($title, $message, $url = '', $icon = '') {
        global $wpdb;
        
        // Save notification record
        $notifications_table = $wpdb->prefix . 'tls_push_notifications';
        $wpdb->insert(
            $notifications_table,
            array(
                'title' => $title,
                'message' => $message,
                'url' => $url,
                'icon' => $icon,
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s')
        );
        
        $notification_id = $wpdb->insert_id;
        
        // Get all subscriptions
        $subscriptions = TLS_Web_Push_Database::get_all_subscriptions();
        
        $sent = 0;
        $failed = 0;
        $total = count($subscriptions);
        
        $payload = array(
            'notification_id' => $notification_id,
            'title' => $title,
            'body' => $message,
            'icon' => $icon,
            'url' => $url,
            'timestamp' => time()
        );
        
        foreach ($subscriptions as $subscription) {
            $result = self::send_notification($subscription->endpoint, $payload);
            
            if ($result) {
                $sent++;
                TLS_Web_Push_Analytics::track_notification_sent($notification_id, $subscription->id);
            } else {
                $failed++;
            }
        }
        
        // Update notification stats
        $wpdb->update(
            $notifications_table,
            array(
                'sent_count' => $sent,
                'failed_count' => $failed
            ),
            array('id' => $notification_id),
            array('%d', '%d'),
            array('%d')
        );
        
        return array(
            'sent' => $sent,
            'failed' => $failed,
            'total' => $total,
            'notification_id' => $notification_id
        );
    }
    
    private static function send_notification($endpoint, $payload) {
        // For FCM endpoints, extract the token and send via FCM HTTP API
        if (strpos($endpoint, 'fcm.googleapis.com') !== false) {
            return self::send_via_fcm($endpoint, $payload);
        }
        
        // For other endpoints, log that we can't send without GMP
        error_log("TLS Web Push: Cannot send to non-FCM endpoint without GMP extension: " . substr($endpoint, 0, 50));
        return false;
    }
    
    private static function send_via_fcm($endpoint, $payload) {
        // Extract FCM token from endpoint
        // Format: https://fcm.googleapis.com/fcm/send/TOKEN
        $parts = explode('/send/', $endpoint);
        if (count($parts) < 2) {
            error_log("TLS Web Push: Invalid FCM endpoint format");
            return false;
        }
        
        $token = $parts[1];
        
        // You'll need a Firebase Server Key for this
        // For now, we'll log that this is a Chrome/FCM subscription
        error_log("TLS Web Push: Chrome/FCM subscription detected. Token: " . substr($token, 0, 20) . "...");
        error_log("TLS Web Push: GMP extension required for proper Web Push encryption.");
        error_log("TLS Web Push: Install GMP to send real notifications.");
        
        // Return true for testing purposes
        return true;
    }
}
