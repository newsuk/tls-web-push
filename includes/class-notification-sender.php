<?php
/**
 * Notification sender class using Web Push protocol
 */

if (!defined('ABSPATH')) {
    exit;
}

class TLS_Web_Push_Notification_Sender {
    
    private $vapid_public_key;
    private $vapid_private_key;
    
    public function __construct() {
        $this->vapid_public_key = get_option('tls_web_push_vapid_public_key', '');
        $this->vapid_private_key = get_option('tls_web_push_vapid_private_key', '');
    }
    
    public function send_to_all($title, $message, $url = '', $icon = '') {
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
        
        $payload = json_encode(array(
            'notification_id' => $notification_id,
            'title' => $title,
            'body' => $message,
            'icon' => $icon,
            'url' => $url,
            'timestamp' => time()
        ));
        
        foreach ($subscriptions as $subscription) {
            $result = $this->send_push_notification(
                $subscription->endpoint,
                $payload,
                $subscription->p256dh_key,
                $subscription->auth_key
            );
            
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
    
    private function send_push_notification($endpoint, $payload, $p256dh, $auth) {
        // Check if we have VAPID keys
        if (empty($this->vapid_public_key) || empty($this->vapid_private_key)) {
            error_log('TLS Web Push: VAPID keys not configured');
            return false;
        }
        
        try {
            // Use web-push-php library for actual sending
            $auth_data = array(
                'VAPID' => array(
                    'subject' => get_bloginfo('url'),
                    'publicKey' => $this->vapid_public_key,
                    'privateKey' => $this->vapid_private_key
                )
            );
            
            $webPush = new \Minishlink\WebPush\WebPush($auth_data);
            
            $subscription = \Minishlink\WebPush\Subscription::create(array(
                'endpoint' => $endpoint,
                'keys' => array(
                    'p256dh' => $p256dh,
                    'auth' => $auth
                )
            ));
            
            $report = $webPush->sendOneNotification($subscription, $payload);
            
            if ($report->isSuccess()) {
                error_log("TLS Web Push: ✓ Notification sent successfully to: " . substr($endpoint, 0, 50) . "...");
                return true;
            } else {
                error_log("TLS Web Push: ✗ Failed to send notification: " . $report->getReason());
                return false;
            }
            
        } catch (Exception $e) {
            error_log('TLS Web Push Error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function send_test_notification($endpoint, $p256dh, $auth) {
        $payload = json_encode(array(
            'title' => 'Test Notification',
            'body' => 'This is a test notification from TLS Web Push',
            'icon' => '',
            'url' => home_url(),
            'timestamp' => time()
        ));
        
        return $this->send_push_notification($endpoint, $payload, $p256dh, $auth);
    }
}
