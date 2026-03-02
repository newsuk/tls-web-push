<?php
if (!defined('ABSPATH')) {
    exit;
}

$total_subscriptions = TLS_Web_Push_Database::get_total_subscriptions();
$opt_in_stats = TLS_Web_Push_Analytics::get_opt_in_stats(30);
$notification_stats = TLS_Web_Push_Analytics::get_notification_stats();
$recent_notifications = TLS_Web_Push_Database::get_recent_notifications(5);
?>

<div class="wrap tls-web-push-admin">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="tls-dashboard">
        <div class="tls-stats-grid">
            <div class="tls-stat-card">
                <div class="tls-stat-icon">
                    <span class="dashicons dashicons-groups"></span>
                </div>
                <div class="tls-stat-content">
                    <h3>Total Subscribers</h3>
                    <p class="tls-stat-number"><?php echo number_format($total_subscriptions); ?></p>
                </div>
            </div>
            
            <div class="tls-stat-card">
                <div class="tls-stat-icon">
                    <span class="dashicons dashicons-yes-alt"></span>
                </div>
                <div class="tls-stat-content">
                    <h3>Opt-in Rate (30 days)</h3>
                    <p class="tls-stat-number"><?php echo $opt_in_stats['conversion_rate']; ?>%</p>
                    <p class="tls-stat-meta"><?php echo $opt_in_stats['accepted']; ?> / <?php echo $opt_in_stats['presented']; ?> presented</p>
                </div>
            </div>
            
            <div class="tls-stat-card">
                <div class="tls-stat-icon">
                    <span class="dashicons dashicons-megaphone"></span>
                </div>
                <div class="tls-stat-content">
                    <h3>Total Sent</h3>
                    <p class="tls-stat-number"><?php echo number_format($notification_stats['total_sent']); ?></p>
                </div>
            </div>
            
            <div class="tls-stat-card">
                <div class="tls-stat-icon">
                    <span class="dashicons dashicons-external"></span>
                </div>
                <div class="tls-stat-content">
                    <h3>Click-Through Rate</h3>
                    <p class="tls-stat-number"><?php echo $notification_stats['click_through_rate']; ?>%</p>
                    <p class="tls-stat-meta"><?php echo number_format($notification_stats['total_clicks']); ?> clicks</p>
                </div>
            </div>
        </div>
        
        <div class="tls-dashboard-sections">
            <div class="tls-section">
                <h2>Recent Notifications</h2>
                <?php if (!empty($recent_notifications)): ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Sent</th>
                                <th>Clicks</th>
                                <th>CTR</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_notifications as $notification): 
                                $ctr = $notification->sent_count > 0 
                                    ? round(($notification->click_count / $notification->sent_count) * 100, 2) 
                                    : 0;
                            ?>
                                <tr>
                                    <td><strong><?php echo esc_html($notification->title); ?></strong></td>
                                    <td><?php echo number_format($notification->sent_count); ?></td>
                                    <td><?php echo number_format($notification->click_count); ?></td>
                                    <td><?php echo $ctr; ?>%</td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($notification->created_at)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No notifications sent yet.</p>
                <?php endif; ?>
            </div>
            
            <div class="tls-section">
                <h2>Quick Actions</h2>
                <div class="tls-quick-actions">
                    <a href="<?php echo admin_url('admin.php?page=tls-web-push-send'); ?>" class="button button-primary button-hero">
                        <span class="dashicons dashicons-megaphone"></span>
                        Send New Notification
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=tls-web-push-analytics'); ?>" class="button button-secondary button-hero">
                        <span class="dashicons dashicons-chart-line"></span>
                        View Analytics
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=tls-web-push-settings'); ?>" class="button button-secondary button-hero">
                        <span class="dashicons dashicons-admin-settings"></span>
                        Configure Settings
                    </a>
                </div>
            </div>
            
            <div class="tls-section tls-setup-guide">
                <h2>Setup Guide</h2>
                <ol>
                    <li>
                        <strong>Generate VAPID Keys:</strong> Go to Settings and generate your VAPID keys (required for web push).
                    </li>
                    <li>
                        <strong>Test Subscription:</strong> Visit your website and allow notifications when prompted.
                    </li>
                    <li>
                        <strong>Send Test Notification:</strong> Use the "Send Notification" page to test.
                    </li>
                    <li>
                        <strong>Monitor Analytics:</strong> Track opt-ins, sends, and click-throughs in the Analytics page.
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
