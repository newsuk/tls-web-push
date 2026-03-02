// Service Worker for TLS Web Push Notifications
// This file handles the actual push notifications

self.addEventListener('install', function(event) {
    console.log('TLS Web Push: Service Worker installing.');
    self.skipWaiting();
});

self.addEventListener('activate', function(event) {
    console.log('TLS Web Push: Service Worker activating.');
    event.waitUntil(clients.claim());
});

self.addEventListener('push', function(event) {
    console.log('TLS Web Push: Push received.');
    
    if (!event.data) {
        console.log('TLS Web Push: Push event but no data.');
        return;
    }
    
    const data = event.data.json();
    
    const title = data.title || 'Notification';
    const options = {
        body: data.body || '',
        icon: data.icon || '',
        badge: data.badge || '',
        data: {
            url: data.url || '/',
            notification_id: data.notification_id || 0
        },
        tag: 'tls-web-push-' + (data.notification_id || Date.now()),
        requireInteraction: false,
        vibrate: [200, 100, 200]
    };
    
    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function(event) {
    console.log('TLS Web Push: Notification clicked.');
    
    event.notification.close();
    
    const urlToOpen = event.notification.data.url || '/';
    const notificationId = event.notification.data.notification_id || 0;
    
    // Track the click
    if (notificationId > 0) {
        fetch('/wp-admin/admin-ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=tls_track_notification_click&notification_id=' + notificationId
        }).catch(err => console.error('Failed to track click:', err));
    }
    
    // Open the URL
    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function(clientList) {
            // Check if there's already a window open with this URL
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if (client.url === urlToOpen && 'focus' in client) {
                    return client.focus();
                }
            }
            // If not, open a new window
            if (clients.openWindow) {
                return clients.openWindow(urlToOpen);
            }
        })
    );
});

self.addEventListener('notificationclose', function(event) {
    console.log('TLS Web Push: Notification closed.');
});
