/**
 * Frontend JavaScript for TLS Web Push
 * Handles subscription, opt-in prompts, and notification permissions
 */

(function($) {
    'use strict';
    
    const TLSWebPush = {
        
        swRegistration: null,
        isSubscribed: false,
        
        init: function() {
            console.log('TLS Web Push: Initializing...');
            console.log('TLS Web Push: Config:', tlsWebPushConfig);
            
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                console.log('TLS Web Push: ✗ Push notifications not supported in this browser');
                return;
            }
            
            console.log('TLS Web Push: ✓ Browser supports push notifications');
            
            // Register service worker first
            this.registerServiceWorker();
            
            // Check subscription and show prompt after a delay
            setTimeout(() => {
                this.initOptInPrompt();
            }, 3000); // Give service worker time to register
        },
        
        registerServiceWorker: function() {
            const self = this;
            
            console.log('TLS Web Push: Registering Service Worker at:', tlsWebPushConfig.serviceWorkerUrl);
            
            navigator.serviceWorker.register(tlsWebPushConfig.serviceWorkerUrl)
                .then(function(swReg) {
                    console.log('TLS Web Push: ✓ Service Worker registered successfully');
                    console.log('TLS Web Push: Service Worker scope:', swReg.scope);
                    self.swRegistration = swReg;
                    
                    // Wait for service worker to be ready
                    return navigator.serviceWorker.ready;
                })
                .then(function(registration) {
                    console.log('TLS Web Push: ✓ Service Worker is ready');
                    self.swRegistration = registration;
                    self.checkSubscriptionStatus();
                })
                .catch(function(error) {
                    console.error('TLS Web Push: ✗ Service Worker registration failed:', error);
                    console.error('TLS Web Push: Error details:', error.message);
                });
        },
        
        checkSubscriptionStatus: function() {
            const self = this;
            
            if (!this.swRegistration) {
                return;
            }
            
            this.swRegistration.pushManager.getSubscription()
                .then(function(subscription) {
                    self.isSubscribed = !(subscription === null);
                    
                    if (self.isSubscribed) {
                        console.log('TLS Web Push: User is subscribed');
                    } else {
                        console.log('TLS Web Push: User is not subscribed');
                    }
                    
                    self.updateUI();
                });
        },
        
        initOptInPrompt: function() {
            const self = this;
            
            // Check if user has already been prompted
            const hasBeenPrompted = localStorage.getItem('tls_web_push_prompted');
            const promptDismissed = localStorage.getItem('tls_web_push_dismissed');
            
            if (hasBeenPrompted && promptDismissed) {
                return;
            }
            
            // Don't show immediately - wait a bit for user to engage
            setTimeout(function() {
                if (!self.isSubscribed && !promptDismissed) {
                    self.showOptInPrompt();
                }
            }, 10000); // Show after 10 seconds
        },
        
        showOptInPrompt: function() {
            const self = this;
            
            // Track that prompt was presented
            this.trackEvent('opt_in_presented');
            localStorage.setItem('tls_web_push_prompted', 'true');
            
            // Create opt-in prompt HTML
            const promptHTML = `
                <div class="tls-push-prompt" id="tls-push-prompt">
                    <div class="tls-push-prompt-content">
                        <button class="tls-push-prompt-close" id="tls-push-prompt-close">×</button>
                        <div class="tls-push-prompt-icon">🔔</div>
                        <h3>Stay Updated!</h3>
                        <p>Get notified about new articles every Thursday, special offers, and product updates.</p>
                        <div class="tls-push-prompt-buttons">
                            <button class="tls-push-btn-primary" id="tls-push-allow">Allow Notifications</button>
                            <button class="tls-push-btn-secondary" id="tls-push-later">Maybe Later</button>
                        </div>
                    </div>
                </div>
            `;
            
            $('body').append(promptHTML);
            
            // Animate in
            setTimeout(function() {
                $('#tls-push-prompt').addClass('show');
            }, 100);
            
            // Handle button clicks
            $('#tls-push-allow').on('click', function() {
                console.log('TLS Web Push: Allow button clicked!');
                self.subscribe();
                // Don't hide the prompt immediately - wait for subscription to complete
                // self.hideOptInPrompt();
            });
            
            $('#tls-push-later, #tls-push-prompt-close').on('click', function() {
                self.trackEvent('opt_in_declined');
                localStorage.setItem('tls_web_push_dismissed', 'true');
                self.hideOptInPrompt();
            });
        },
        
        hideOptInPrompt: function() {
            $('#tls-push-prompt').removeClass('show');
            setTimeout(function() {
                $('#tls-push-prompt').remove();
            }, 300);
        },
        
        subscribe: function() {
            const self = this;
            
            console.log('TLS Web Push: Starting subscription process...');
            console.log('TLS Web Push: Current notification permission:', Notification.permission);
            
            // Check current permission state
            if (Notification.permission === 'denied') {
                console.error('TLS Web Push: Notification permission is DENIED');
                alert('Notifications are blocked. Please click the lock icon in the address bar and allow notifications.');
                return;
            }
            
            // Check if we already have a service worker registration
            if (this.swRegistration) {
                console.log('TLS Web Push: Using existing Service Worker registration');
                this.doSubscribe(this.swRegistration);
                return;
            }
            
            // Wait for service worker to be ready before subscribing
            console.log('TLS Web Push: Waiting for Service Worker to be ready...');
            navigator.serviceWorker.ready.then(function(registration) {
                console.log('TLS Web Push: Service Worker ready, registration:', registration);
                self.swRegistration = registration;
                self.doSubscribe(registration);
            })
            .catch(function(err) {
                console.error('TLS Web Push: ✗ Failed to get Service Worker:', err);
                console.error('TLS Web Push: Error name:', err.name);
                console.error('TLS Web Push: Error message:', err.message);
                alert('Failed to access Service Worker: ' + err.message);
            });
        },
        
        doSubscribe: function(registration) {
            const self = this;
            
            console.log('TLS Web Push: doSubscribe called with registration:', registration);
            
            if (!tlsWebPushConfig.vapidPublicKey) {
                console.error('TLS Web Push: VAPID key not configured');
                alert('VAPID keys not configured. Please configure in WordPress admin: Web Push → Settings');
                return;
            }
            
            console.log('TLS Web Push: Using VAPID key:', tlsWebPushConfig.vapidPublicKey.substring(0, 20) + '...');
            console.log('TLS Web Push: Requesting push notification permission...');
            
            const applicationServerKey = self.urlB64ToUint8Array(tlsWebPushConfig.vapidPublicKey);
            console.log('TLS Web Push: Application server key converted, length:', applicationServerKey.length);
            
            console.log('TLS Web Push: Calling pushManager.subscribe()...');
            registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: applicationServerKey
            })
            .then(function(subscription) {
                console.log('TLS Web Push: pushManager.subscribe() returned:', subscription);
                console.log('TLS Web Push: ✓ User subscribed:', subscription.endpoint.substring(0, 50) + '...');
                self.isSubscribed = true;
                self.updateSubscriptionOnServer(subscription);
                self.updateUI();
                // Hide the prompt after successful subscription
                self.hideOptInPrompt();
            })
            .catch(function(err) {
                console.error('TLS Web Push: ✗ Failed to subscribe:', err);
                console.error('TLS Web Push: Error name:', err.name);
                console.error('TLS Web Push: Error message:', err.message);
                console.error('TLS Web Push: Error stack:', err.stack);
                alert('Failed to subscribe: ' + err.message);
            });
        },
        
        unsubscribe: function() {
            const self = this;
            
            this.swRegistration.pushManager.getSubscription()
                .then(function(subscription) {
                    if (subscription) {
                        return subscription.unsubscribe();
                    }
                })
                .then(function() {
                    self.removeSubscriptionFromServer();
                    self.isSubscribed = false;
                    self.updateUI();
                    console.log('TLS Web Push: User unsubscribed');
                })
                .catch(function(error) {
                    console.error('TLS Web Push: Error unsubscribing:', error);
                });
        },
        
        updateSubscriptionOnServer: function(subscription) {
            const subscriptionJson = subscription.toJSON();
            
            console.log('TLS Web Push: Sending subscription to server...', subscriptionJson);
            
            // Use standard WordPress AJAX format
            $.post(tlsWebPushConfig.ajaxUrl, {
                action: 'tls_subscribe_push',
                nonce: tlsWebPushConfig.nonce,
                subscription: JSON.stringify(subscriptionJson)
            })
            .done(function(response) {
                console.log('TLS Web Push: Server response:', response);
                if (response.success) {
                    console.log('TLS Web Push: ✓ Subscription saved successfully!');
                    alert('✓ You are now subscribed to notifications!');
                } else {
                    console.error('TLS Web Push: Server error:', response.data);
                    alert('Error saving subscription: ' + response.data);
                }
            })
            .fail(function(xhr, status, error) {
                console.error('TLS Web Push: AJAX failed:', status, error);
                console.error('Response:', xhr.responseText);
                alert('Failed to save subscription. Check console for details.');
            });
        },
        
        removeSubscriptionFromServer: function() {
            this.swRegistration.pushManager.getSubscription()
                .then(function(subscription) {
                    if (subscription) {
                        const subscriptionJson = subscription.toJSON();
                        
                        $.post(tlsWebPushConfig.ajaxUrl, {
                            action: 'tls_unsubscribe_push',
                            nonce: tlsWebPushConfig.nonce,
                            endpoint: subscriptionJson.endpoint
                        });
                    }
                });
        },
        
        updateUI: function() {
            // Update any subscribe/unsubscribe buttons in your theme
            if (this.isSubscribed) {
                $('.tls-subscribe-btn').text('Unsubscribe').addClass('subscribed');
            } else {
                $('.tls-subscribe-btn').text('Subscribe').removeClass('subscribed');
            }
        },
        
        trackEvent: function(eventType) {
            $.post(tlsWebPushConfig.ajaxUrl, {
                action: 'tls_track_push_event',
                nonce: tlsWebPushConfig.nonce,
                event_type: eventType
            }).fail(function(xhr, status, error) {
                console.warn('TLS Web Push: Failed to track event:', eventType, error);
            });
        },
        
        urlB64ToUint8Array: function(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding)
                .replace(/\-/g, '+')
                .replace(/_/g, '/');
            
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        TLSWebPush.init();
        
        // Handle manual subscribe buttons
        $(document).on('click', '.tls-subscribe-btn', function(e) {
            e.preventDefault();
            
            if (TLSWebPush.isSubscribed) {
                TLSWebPush.unsubscribe();
            } else {
                TLSWebPush.subscribe();
            }
        });
    });
    
    // Make available globally
    window.TLSWebPush = TLSWebPush;
    
})(jQuery);
