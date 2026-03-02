<?php
if (!defined('ABSPATH')) {
    exit;
}

// Handle settings save
if (isset($_POST['tls_web_push_save_settings']) && check_admin_referer('tls_web_push_settings')) {
    update_option('tls_web_push_vapid_public_key', sanitize_text_field($_POST['vapid_public_key']));
    update_option('tls_web_push_vapid_private_key', sanitize_text_field($_POST['vapid_private_key']));
    
    echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
}

// Handle VAPID key generation
if (isset($_POST['tls_web_push_generate_vapid']) && check_admin_referer('tls_web_push_generate_vapid')) {
    require_once TLS_WEB_PUSH_PLUGIN_DIR . 'includes/class-vapid-generator.php';
    
    $keys = TLS_Web_Push_VAPID_Generator::generate_keys();
    
    if (is_wp_error($keys)) {
        $generate_error = $keys->get_error_message();
    } else {
        $generated_public_key = $keys['publicKey'];
        $generated_private_key = $keys['privateKey'];
        $keys_generated = true;
    }
}

$vapid_public_key = get_option('tls_web_push_vapid_public_key', '');
$vapid_private_key = get_option('tls_web_push_vapid_private_key', '');
?>

<div class="wrap tls-web-push-admin">
    <h1>Web Push Settings</h1>
    
    <div class="tls-settings-content">
        <div class="tls-settings-main">
            <form method="post" action="">
                <?php wp_nonce_field('tls_web_push_settings'); ?>
                
                <h2>VAPID Keys Configuration</h2>
                <p class="description">
                    VAPID keys are required for sending web push notifications. They provide a way for push services 
                    to contact you if there's a problem with your notifications.
                </p>
                
                <?php if (isset($generate_message)): ?>
                    <div class="notice notice-info">
                        <p><strong>How to Generate VAPID Keys:</strong></p>
                        <ol>
                            <li>Use the button below to generate keys automatically</li>
                            <li>Or visit <a href="https://vapidkeys.com/" target="_blank">VapidKeys.com</a></li>
                            <li>Or use web-push library: <code>npx web-push generate-vapid-keys</code></li>
                        </ol>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($keys_generated)): ?>
                    <div class="notice notice-success">
                        <p><strong>✅ VAPID Keys Generated Successfully!</strong></p>
                        <p>Your keys have been generated below. Copy them to the fields and click "Save Settings".</p>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($generate_error)): ?>
                    <div class="notice notice-error">
                        <p><strong>Error generating keys:</strong> <?php echo esc_html($generate_error); ?></p>
                        <p>Please use an online generator: <a href="https://vapidkeys.com/" target="_blank">VapidKeys.com</a></p>
                    </div>
                <?php endif; ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="vapid_public_key">VAPID Public Key</label>
                        </th>
                        <td>
                            <input type="text" id="vapid_public_key" name="vapid_public_key" 
                                   value="<?php echo esc_attr(isset($generated_public_key) ? $generated_public_key : $vapid_public_key); ?>" 
                                   class="large-text code" />
                            <p class="description">Your VAPID public key (starts with "B")</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="vapid_private_key">VAPID Private Key</label>
                        </th>
                        <td>
                            <input type="password" id="vapid_private_key" name="vapid_private_key" 
                                   value="<?php echo esc_attr(isset($generated_private_key) ? $generated_private_key : $vapid_private_key); ?>" 
                                   class="large-text code" />
                            <button type="button" class="button" onclick="togglePasswordVisibility()">Show/Hide</button>
                            <p class="description">Your VAPID private key (keep this secret!)</p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="tls_web_push_save_settings" class="button button-primary" value="Save Settings" />
                </p>
            </form>
            
            <hr />
            
            <h2>Generate New VAPID Keys</h2>
            <p class="description">
                Click below to automatically generate VAPID keys using your server's OpenSSL.
            </p>
            <form method="post" action="">
                <?php wp_nonce_field('tls_web_push_generate_vapid'); ?>
                <p>
                    <input type="submit" name="tls_web_push_generate_vapid" 
                           class="button button-primary" value="🔑 Generate VAPID Keys" />
                </p>
            </form>
            
            <p class="description">
                <strong>Alternative methods:</strong><br>
                • <a href="https://vapidkeys.com/" target="_blank">VapidKeys.com</a> (online generator)<br>
                • <a href="https://d3v.one/vapid-key-generator/" target="_blank">D3v.one VAPID Generator</a><br>
                • Command line: <code>npx web-push generate-vapid-keys</code>
            </p>
            
            <hr />
            
            <h2>Notification Settings</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Service Worker</th>
                    <td>
                        <code><?php echo TLS_WEB_PUSH_PLUGIN_URL . 'service-worker.js'; ?></code>
                        <p class="description">Service worker is automatically registered on your site</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">Site URL</th>
                    <td>
                        <code><?php echo home_url(); ?></code>
                        <p class="description">Your site must be served over HTTPS for web push to work (except on localhost)</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="tls-settings-sidebar">
            <div class="tls-info-box">
                <h3>📋 Setup Checklist</h3>
                <ul class="tls-checklist">
                    <li class="<?php echo !empty($vapid_public_key) ? 'complete' : ''; ?>">
                        Generate VAPID keys
                    </li>
                    <li class="<?php echo !empty($vapid_public_key) ? 'complete' : ''; ?>">
                        Configure keys in settings
                    </li>
                    <li>Visit your site and test subscription</li>
                    <li>Send a test notification</li>
                    <li>Monitor analytics</li>
                </ul>
            </div>
            
            <div class="tls-info-box">
                <h3>💡 Tips</h3>
                <ul>
                    <li>Keep your private key secure</li>
                    <li>HTTPS is required (except localhost)</li>
                    <li>Test on different browsers</li>
                    <li>Optimize notification timing</li>
                </ul>
            </div>
            
            <div class="tls-info-box">
                <h3>🔗 Resources</h3>
                <ul>
                    <li><a href="https://web.dev/push-notifications-overview/" target="_blank">Web Push Notifications Guide</a></li>
                    <li><a href="https://developer.mozilla.org/en-US/docs/Web/API/Push_API" target="_blank">MDN Push API Docs</a></li>
                    <li><a href="https://web-push-codelab.glitch.me/" target="_blank">VAPID Key Generator</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    var input = document.getElementById('vapid_private_key');
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}
</script>
