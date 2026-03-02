<?php
if (!defined('ABSPATH')) {
    exit;
}

$days_filter = isset($_GET['days']) ? intval($_GET['days']) : 30;
$opt_in_stats = TLS_Web_Push_Analytics::get_opt_in_stats($days_filter);
$notification_stats = TLS_Web_Push_Analytics::get_notification_stats();
$top_notifications = TLS_Web_Push_Analytics::get_top_notifications(10);
$analytics_by_date = TLS_Web_Push_Analytics::get_analytics_by_date($days_filter);
?>

<div class="wrap tls-web-push-admin">
    <h1>Analytics Dashboard</h1>
    
    <div class="tls-analytics-filters">
        <label for="days-filter">Time Period:</label>
        <select id="days-filter" onchange="window.location.href='?page=tls-web-push-analytics&days=' + this.value">
            <option value="7" <?php selected($days_filter, 7); ?>>Last 7 Days</option>
            <option value="30" <?php selected($days_filter, 30); ?>>Last 30 Days</option>
            <option value="90" <?php selected($days_filter, 90); ?>>Last 90 Days</option>
        </select>
    </div>
    
    <div class="tls-analytics-section">
        <h2>Key Metrics</h2>
        <p class="description">These metrics help measure the effectiveness of your web push notification strategy.</p>
        
        <div class="tls-metrics-grid">
            <div class="tls-metric-card">
                <h3>1. Opt-In Presentation</h3>
                <div class="tls-metric-value"><?php echo number_format($opt_in_stats['presented']); ?></div>
                <p>Users who were shown the opt-in prompt</p>
            </div>
            
            <div class="tls-metric-card">
                <h3>2. Opt-In Acceptance</h3>
                <div class="tls-metric-value"><?php echo number_format($opt_in_stats['accepted']); ?></div>
                <p>Users who subscribed to notifications</p>
                <div class="tls-metric-rate">
                    Conversion Rate: <strong><?php echo $opt_in_stats['conversion_rate']; ?>%</strong>
                </div>
            </div>
            
            <div class="tls-metric-card">
                <h3>3. Notifications Received</h3>
                <div class="tls-metric-value"><?php echo number_format($notification_stats['total_sent']); ?></div>
                <p>Total notifications successfully delivered</p>
            </div>
            
            <div class="tls-metric-card">
                <h3>4. Notification Clicks</h3>
                <div class="tls-metric-value"><?php echo number_format($notification_stats['total_clicks']); ?></div>
                <p>Users who clicked through to your site</p>
                <div class="tls-metric-rate">
                    CTR: <strong><?php echo $notification_stats['click_through_rate']; ?>%</strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="tls-analytics-section">
        <h2>Top Performing Notifications</h2>
        <?php if (!empty($top_notifications)): ?>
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
                    <?php foreach ($top_notifications as $notification): ?>
                        <tr>
                            <td><strong><?php echo esc_html($notification['title']); ?></strong></td>
                            <td><?php echo number_format($notification['sent_count']); ?></td>
                            <td><?php echo number_format($notification['click_count']); ?></td>
                            <td>
                                <span class="tls-ctr-badge <?php echo $notification['ctr'] >= 10 ? 'high' : ($notification['ctr'] >= 5 ? 'medium' : 'low'); ?>">
                                    <?php echo $notification['ctr']; ?>%
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($notification['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No notifications data available yet.</p>
        <?php endif; ?>
    </div>
    
    <div class="tls-analytics-section">
        <h2>Insights & Recommendations</h2>
        <div class="tls-insights">
            <?php
            $ctr = $notification_stats['click_through_rate'];
            $conversion = $opt_in_stats['conversion_rate'];
            ?>
            
            <?php if ($conversion < 20): ?>
                <div class="tls-insight warning">
                    <span class="dashicons dashicons-warning"></span>
                    <div>
                        <strong>Low Opt-In Rate</strong>
                        <p>Your opt-in conversion rate is <?php echo $conversion; ?>%. Consider improving your opt-in prompt timing or messaging to increase subscriptions.</p>
                    </div>
                </div>
            <?php elseif ($conversion >= 40): ?>
                <div class="tls-insight success">
                    <span class="dashicons dashicons-yes-alt"></span>
                    <div>
                        <strong>Great Opt-In Rate!</strong>
                        <p>Your <?php echo $conversion; ?>% opt-in rate is excellent. Keep up the good work!</p>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($ctr > 0 && $ctr < 5): ?>
                <div class="tls-insight warning">
                    <span class="dashicons dashicons-warning"></span>
                    <div>
                        <strong>Low Click-Through Rate</strong>
                        <p>Your CTR is <?php echo $ctr; ?>%. Try making your notification titles more compelling or ensuring your timing aligns with user activity.</p>
                    </div>
                </div>
            <?php elseif ($ctr >= 10): ?>
                <div class="tls-insight success">
                    <span class="dashicons dashicons-yes-alt"></span>
                    <div>
                        <strong>Excellent CTR!</strong>
                        <p>Your <?php echo $ctr; ?>% click-through rate shows users are highly engaged with your notifications.</p>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="tls-insight info">
                <span class="dashicons dashicons-lightbulb"></span>
                <div>
                    <strong>Best Practices</strong>
                    <ul>
                        <li>Send notifications on Thursday when new articles are published</li>
                        <li>Keep titles under 50 characters for mobile devices</li>
                        <li>Test different message formats to see what resonates</li>
                        <li>Don't over-send - 1-2 notifications per week is ideal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="tls-analytics-section">
        <h2>Export Data</h2>
        <p>Download your analytics data for further analysis:</p>
        <button type="button" class="button" id="export-csv-btn">
            <span class="dashicons dashicons-download"></span>
            Export to CSV
        </button>
    </div>
</div>
