# TLS Web Push - How It Works

## 📊 Data Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         USER VISITS SITE                         │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Frontend JavaScript (frontend.js) Loads                        │
│  • Registers Service Worker                                     │
│  • Checks if user already subscribed                            │
│  • Waits 10 seconds                                             │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Shows Opt-In Prompt (if not already subscribed)                │
│  📊 METRIC 1: "Opt-In Presented" - Tracked to Analytics        │
└────────────────────────────┬────────────────────────────────────┘
                             │
                    ┌────────┴────────┐
                    │                 │
                    ▼                 ▼
          ┌─────────────────┐  ┌──────────────┐
          │ User Clicks     │  │ User Clicks  │
          │ "Allow"         │  │ "Maybe Later"│
          └────────┬────────┘  └──────┬───────┘
                   │                   │
                   │                   ▼
                   │           ┌──────────────────┐
                   │           │ Track "Declined" │
                   │           │ Don't show again │
                   │           └──────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────────────────┐
│  Browser Shows Permission Dialog                                │
│  User grants permission                                         │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Create Subscription                                            │
│  • Generate subscription object with endpoint                   │
│  • Contains auth keys and endpoint URL                          │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Send to Server (AJAX)                                          │
│  • Endpoint: wp-ajax.php?action=tls_subscribe_push             │
│  • Data: subscription JSON                                      │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  WordPress Backend (tls-web-push.php)                           │
│  • Validates request                                            │
│  • Checks if already exists                                     │
│  • Saves to database (wp_tls_push_subscriptions)              │
│  📊 METRIC 2: "Opt-In Accepted" - Tracked to Analytics        │
└─────────────────────────────────────────────────────────────────┘


═══════════════════════════════════════════════════════════════════
           ADMIN SENDS NOTIFICATION
═══════════════════════════════════════════════════════════════════

┌─────────────────────────────────────────────────────────────────┐
│  Admin Interface (admin-send.php)                               │
│  • Admin fills in notification form                             │
│  • Title, Message, URL, Icon                                    │
│  • Clicks "Send to All Subscribers"                             │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  AJAX Request to Backend                                        │
│  • Endpoint: wp-ajax.php?action=tls_send_push_notification     │
│  • Data: notification content                                   │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Notification Sender (class-notification-sender.php)            │
│  1. Save notification to database (wp_tls_push_notifications)  │
│  2. Get all subscribers from database                           │
│  3. For each subscriber:                                        │
│     • Send push notification via Web Push protocol              │
│     • Track success/failure                                     │
│  📊 METRIC 3: "Notifications Sent" - Tracked per subscriber   │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Push Service (Browser Vendor)                                  │
│  • Apple Push Notification service (Safari)                     │
│  • Firebase Cloud Messaging (Chrome/Firefox)                    │
│  • Windows Push Notification Services (Edge)                    │
│  Delivers notification to user's device                         │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  Service Worker (service-worker.js) Receives Push              │
│  • Event: 'push'                                                │
│  • Extracts notification data                                   │
│  • Shows notification to user                                   │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  User Sees Notification                                         │
│  [Icon] Title                                                   │
│        Message text                                             │
│        yoursite.com                                             │
└────────────────────────────┬────────────────────────────────────┘
                             │
                    ┌────────┴────────┐
                    │                 │
                    ▼                 ▼
          ┌─────────────────┐  ┌──────────────┐
          │ User Clicks     │  │ User Ignores │
          │ Notification    │  │ or Closes    │
          └────────┬────────┘  └──────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────────────────┐
│  Service Worker Click Handler                                   │
│  1. Close notification                                          │
│  2. Track click (AJAX to wp-ajax.php)                          │
│  3. Open URL in browser                                         │
│  📊 METRIC 4: "Notification Clicked" - Tracked to Analytics   │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│  WordPress Backend Updates Stats                                │
│  • Increment click count for notification                       │
│  • Update analytics table                                       │
│  • Calculate CTR                                                │
└─────────────────────────────────────────────────────────────────┘


═══════════════════════════════════════════════════════════════════
           ADMIN VIEWS ANALYTICS
═══════════════════════════════════════════════════════════════════

┌─────────────────────────────────────────────────────────────────┐
│  Analytics Dashboard (admin-analytics.php)                      │
│                                                                 │
│  METRIC 1: Opt-In Presentations                                │
│  └─> Query: wp_tls_push_analytics                             │
│      WHERE event_type = 'opt_in_presented'                     │
│                                                                 │
│  METRIC 2: Opt-In Acceptances                                  │
│  └─> Query: wp_tls_push_analytics                             │
│      WHERE event_type = 'opt_in_accepted'                      │
│  └─> Calculate: (accepted / presented) * 100 = Conversion %   │
│                                                                 │
│  METRIC 3: Notifications Sent                                  │
│  └─> Query: wp_tls_push_notifications                         │
│      SUM(sent_count)                                           │
│                                                                 │
│  METRIC 4: Notification Clicks                                 │
│  └─> Query: wp_tls_push_notifications                         │
│      SUM(click_count)                                          │
│  └─> Calculate: (clicks / sent) * 100 = CTR %                 │
│                                                                 │
│  TOP PERFORMERS:                                               │
│  └─> ORDER BY click_count DESC                                │
│                                                                 │
│  INSIGHTS:                                                     │
│  └─> Automatic recommendations based on metrics               │
└─────────────────────────────────────────────────────────────────┘


═══════════════════════════════════════════════════════════════════
           DATABASE TABLES
═══════════════════════════════════════════════════════════════════

wp_tls_push_subscriptions
┌─────────┬──────────┬──────────┬───────────┬────────────┐
│ id      │ endpoint │ auth_key │ p256dh_key│ created_at │
├─────────┼──────────┼──────────┼───────────┼────────────┤
│ 1       │ https:// │ abc123   │ xyz789    │ 2025-12-12 │
│ 2       │ https:// │ def456   │ uvw012    │ 2025-12-12 │
└─────────┴──────────┴──────────┴───────────┴────────────┘

wp_tls_push_notifications
┌────┬────────┬──────────┬────────────┬──────────┬─────────────┐
│ id │ title  │ message  │ sent_count │ failed   │ click_count │
├────┼────────┼──────────┼────────────┼──────────┼─────────────┤
│ 1  │ New... │ This...  │ 150        │ 2        │ 23          │
│ 2  │ Spec...│ Save...  │ 150        │ 1        │ 45          │
└────┴────────┴──────────┴────────────┴──────────┴─────────────┘

wp_tls_push_analytics
┌────┬──────────────────────┬─────────────────┬────────────┐
│ id │ event_type           │ notification_id │ created_at │
├────┼──────────────────────┼─────────────────┼────────────┤
│ 1  │ opt_in_presented     │ NULL            │ 2025-12-12 │
│ 2  │ opt_in_accepted      │ NULL            │ 2025-12-12 │
│ 3  │ notification_sent    │ 1               │ 2025-12-12 │
│ 4  │ notification_clicked │ 1               │ 2025-12-12 │
└────┴──────────────────────┴─────────────────┴────────────┘


═══════════════════════════════════════════════════════════════════
           FILE RESPONSIBILITIES
═══════════════════════════════════════════════════════════════════

tls-web-push.php
├─> Main plugin initialization
├─> Register hooks and filters
├─> Load dependencies
└─> Handle AJAX endpoints

includes/class-database.php
├─> Create database tables on activation
├─> Query subscriptions
└─> Query notifications

includes/class-notification-sender.php
├─> Send notifications to subscribers
├─> Use Web Push protocol
└─> Track success/failure

includes/class-analytics.php
├─> Track all events
├─> Calculate metrics
└─> Generate reports

templates/admin-dashboard.php
└─> Show overview with stats

templates/admin-send.php
└─> Send notification interface

templates/admin-analytics.php
└─> Display all metrics and insights

templates/admin-settings.php
└─> Configure VAPID keys

assets/js/frontend.js
├─> Register service worker
├─> Handle subscription
├─> Show opt-in prompt
└─> Track events

assets/js/admin.js
├─> Handle notification sending
├─> Update live preview
└─> Apply templates

service-worker.js
├─> Receive push events
├─> Display notifications
├─> Handle clicks
└─> Track clicks


═══════════════════════════════════════════════════════════════════
           THE 4 KEY METRICS ANSWERED
═══════════════════════════════════════════════════════════════════

❓ 1. How many users have been presented with the prompt to opt in?
   ✅ Tracked when prompt shown → Analytics table
   ✅ Displayed in Analytics > "Opt-In Presentations"

❓ 2. How many users receive a notification?
   ✅ Tracked when notification sent → Notifications table
   ✅ Displayed in Analytics > "Total Sent" per notification

❓ 3. How many users arrive at the website from a notification?
   ✅ Tracked when notification clicked → Analytics table
   ✅ Displayed in Analytics > "Notification Clicks" & CTR %
```

## 🔐 Security & Privacy

- VAPID keys authenticate your server
- Subscriptions encrypted end-to-end
- No personal data collected
- User can unsubscribe anytime
- HTTPS required for security

## 🎯 Testing Path

1. **Activate** → Plugin creates tables
2. **Configure** → Add VAPID keys
3. **Subscribe** → User allows notifications (METRIC 1 & 2 tracked)
4. **Send** → Admin sends notification (METRIC 3 tracked)
5. **Click** → User clicks notification (METRIC 4 tracked)
6. **Analyze** → View all metrics in dashboard
