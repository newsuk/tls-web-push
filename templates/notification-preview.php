<?php
/**
 * Notification Preview Page
 * Shows exactly how push notifications will appear
 */

// Load WordPress
require_once(__DIR__ . '/../../../../wp-load.php');

if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
}

$title = isset($_GET['title']) ? sanitize_text_field($_GET['title']) : 'Prince of the printed word';
$message = isset($_GET['message']) ? sanitize_text_field($_GET['message']) : 'What if everything written by John Updike except his letters were to be obliterated from the Earth?';
$url = isset($_GET['url']) ? esc_url($_GET['url']) : 'https://www.the-tls.com/lives/letters/a-life-in-letters-john-updike-book-review';
$icon = isset($_GET['icon']) ? esc_url($_GET['icon']) : 'https://www.the-tls.com/wp-content/uploads/2025/12/p4-shulman-jpg-1044321221.jpg';
$site_name = isset($_GET['site']) ? sanitize_text_field($_GET['site']) : 'TLS';

// If no icon, use site icon or default
if (empty($icon)) {
    $icon = get_site_icon_url(192);
    if (empty($icon)) {
        $icon = TLS_WEB_PUSH_PLUGIN_URL . 'assets/images/default-icon.png';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Push Notification Preview - TLS Web Push</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .preview-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .preview-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .platform-icon {
            width: 24px;
            height: 24px;
        }
        
        /* Chrome Style Notification */
        .notification-chrome {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .notification-header {
            display: flex;
            align-items: center;
            padding: 12px 16px 8px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .notification-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            margin-right: 12px;
            object-fit: cover;
            background: #f0f0f0;
        }
        
        .notification-source {
            flex: 1;
        }
        
        .notification-site {
            font-size: 13px;
            color: #5f6368;
            font-weight: 500;
        }
        
        .notification-time {
            font-size: 11px;
            color: #9aa0a6;
        }
        
        .notification-body {
            padding: 12px 16px 16px;
        }
        
        .notification-title {
            font-size: 14px;
            font-weight: 600;
            color: #202124;
            margin-bottom: 4px;
            line-height: 1.4;
        }
        
        .notification-message {
            font-size: 13px;
            color: #5f6368;
            line-height: 1.5;
        }
        
        /* Firefox Style */
        .notification-firefox {
            background: #fff;
            border: 1px solid #d4d4d4;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            padding: 12px;
            gap: 12px;
        }
        
        .notification-firefox .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            flex-shrink: 0;
        }
        
        .notification-firefox .notification-content {
            flex: 1;
        }
        
        .notification-firefox .notification-title {
            font-size: 13px;
            font-weight: 600;
            color: #0c0c0d;
            margin-bottom: 4px;
        }
        
        .notification-firefox .notification-message {
            font-size: 12px;
            color: #737373;
            line-height: 1.4;
        }
        
        /* macOS Style */
        .notification-macos {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(40px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            padding: 16px;
        }
        
        .notification-macos-header {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 8px;
        }
        
        .notification-macos .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
        }
        
        .notification-macos .notification-source {
            flex: 1;
        }
        
        .notification-macos .notification-site {
            font-size: 13px;
            font-weight: 600;
            color: #000;
            margin-bottom: 2px;
        }
        
        .notification-macos .notification-time {
            font-size: 11px;
            color: #86868b;
        }
        
        .notification-macos .notification-title {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 4px;
        }
        
        .notification-macos .notification-message {
            font-size: 13px;
            color: #3c3c43;
            line-height: 1.4;
        }
        
        /* Windows Style */
        .notification-windows {
            background: #2d2d2d;
            color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            padding: 16px;
        }
        
        .notification-windows-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .notification-windows .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
        }
        
        .notification-windows .notification-site {
            font-size: 12px;
            color: #e5e5e5;
            font-weight: 500;
        }
        
        .notification-windows .notification-title {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 6px;
        }
        
        .notification-windows .notification-message {
            font-size: 13px;
            color: #c7c7c7;
            line-height: 1.4;
        }
        
        /* Mobile Styles */
        .notification-mobile {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .notification-mobile-header {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            background: #f8f8f8;
            gap: 10px;
        }
        
        .notification-mobile .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
        }
        
        .notification-mobile .notification-site {
            font-size: 12px;
            color: #666;
            font-weight: 600;
        }
        
        .notification-mobile .notification-time {
            font-size: 11px;
            color: #999;
            margin-left: auto;
        }
        
        .notification-mobile-body {
            padding: 16px;
        }
        
        .notification-mobile .notification-title {
            font-size: 15px;
            font-weight: 600;
            color: #000;
            margin-bottom: 6px;
        }
        
        .notification-mobile .notification-message {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }
        
        .edit-form {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .btn {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: opacity 0.3s;
        }
        
        .back-link:hover {
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📱 Push Notification Preview</h1>
            <p>See exactly how your notifications will appear on different platforms</p>
        </div>
        
        <div class="preview-grid">
            <!-- Chrome Desktop -->
            <div class="preview-card">
                <div class="preview-title">
                    <svg class="platform-icon" viewBox="0 0 24 24" fill="#4285F4"><path d="M12 0C5.37 0 0 5.37 0 12s5.37 12 12 12 12-5.37 12-12S18.63 0 12 0zm5.94 9h-3.82c.39-1.44.54-2.31.54-2.31S15.34 3.67 12 3.67c-3.34 0-2.66 3.02-2.66 3.02s.15.87.54 2.31H6.06c-.42 0-.75.34-.75.75v7.5c0 .41.33.75.75.75h11.88c.42 0 .75-.34.75-.75v-7.5c0-.41-.33-.75-.75-.75z"/></svg>
                    Chrome (Desktop)
                </div>
                <div class="notification-chrome">
                    <div class="notification-header">
                        <img src="<?php echo esc_url($icon); ?>" alt="Icon" class="notification-icon" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Crect fill=%22%23667eea%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%22 y=%2250%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2240%22 font-family=%22Arial%22%3E🔔%3C/text%3E%3C/svg%3E'">
                        <div class="notification-source">
                            <div class="notification-site"><?php echo esc_html($site_name); ?></div>
                            <div class="notification-time">Just now • the-tls.com</div>
                        </div>
                    </div>
                    <div class="notification-body">
                        <div class="notification-title"><?php echo esc_html($title); ?></div>
                        <div class="notification-message"><?php echo esc_html($message); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Firefox -->
            <div class="preview-card">
                <div class="preview-title">
                    <svg class="platform-icon" viewBox="0 0 24 24" fill="#FF7139"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm7.388 10.313c-.073.59-.447 2.287-2.285 4.288-1.88 2.048-3.465 3.035-3.465 3.035s2.015-.895 2.994-2.645c.98-1.75.583-3.362.583-3.362s-.328 1.308-1.646 2.203c-1.317.895-2.91.895-2.91.895s1.123-.895 1.81-2.15c.685-1.256.582-2.485.582-2.485s-.254 1.05-1.194 1.945c-.94.895-2.284 1.232-2.284 1.232s.94-.597 1.492-1.492c.552-.895.567-1.97.567-1.97s-.328.82-1.045 1.492c-.716.67-1.79.97-1.79.97s.67-.448 1.088-1.194c.418-.746.433-1.567.433-1.567s-.358.597-.91 1.045c-.552.447-1.268.567-1.268.567s.448-.224.806-.672c.358-.448.493-1.03.493-1.03s-.238.373-.597.672c-.358.298-.83.418-.83.418s.298-.15.552-.433c.254-.284.328-.687.328-.687s-.179.239-.433.418c-.254.18-.597.254-.597.254s.194-.09.374-.284c.179-.194.224-.492.224-.492s-.12.164-.284.284c-.164.12-.403.164-.403.164s.134-.06.254-.194c.12-.135.134-.343.134-.343s-.075.119-.194.209c-.12.09-.284.119-.284.119s.09-.045.18-.135c.09-.09.09-.239.09-.239s-.045.09-.135.15c-.09.06-.195.075-.195.075s.06-.03.12-.09c.06-.06.06-.165.06-.165s-.03.06-.09.105c-.06.045-.135.06-.135.06s.045-.015.075-.06c.03-.045.03-.105.03-.105s-.015.045-.06.075c-.045.03-.09.045-.09.045s.03-.015.045-.045c.015-.03.015-.075.015-.075s-.015.03-.045.06c-.03.015-.06.03-.06.03s.015-.015.03-.045c.015-.015.015-.06.015-.06z"/></svg>
                    Firefox
                </div>
                <div class="notification-firefox">
                    <img src="<?php echo esc_url($icon); ?>" alt="Icon" class="notification-icon" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Crect fill=%22%23667eea%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%22 y=%2250%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2240%22 font-family=%22Arial%22%3E🔔%3C/text%3E%3C/svg%3E'">
                    <div class="notification-content">
                        <div class="notification-site"><?php echo esc_html(get_bloginfo('name')); ?></div>
                        <div class="notification-title"><?php echo esc_html($title); ?></div>
                        <div class="notification-message"><?php echo esc_html($message); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- macOS -->
            <div class="preview-card">
                <div class="preview-title">
                    <svg class="platform-icon" viewBox="0 0 24 24" fill="#000"><path d="M17.05 20.28c-.98.95-2.05.88-3.08.4-1.09-.5-2.08-.48-3.24 0-1.44.62-2.2.44-3.06-.4C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
                    macOS
                </div>
                <div class="notification-macos">
                    <div class="notification-macos-header">
                        <img src="<?php echo esc_url($icon); ?>" alt="Icon" class="notification-icon" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Crect fill=%22%23667eea%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%22 y=%2250%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2240%22 font-family=%22Arial%22%3E🔔%3C/text%3E%3C/svg%3E'">
                        <div class="notification-source">
                            <div class="notification-site"><?php echo esc_html($site_name); ?></div>
                            <div class="notification-time">now</div>
                        </div>
                    </div>
                    <div class="notification-title"><?php echo esc_html($title); ?></div>
                    <div class="notification-message"><?php echo esc_html($message); ?></div>
                </div>
            </div>
            
            <!-- Windows -->
            <div class="preview-card">
                <div class="preview-title">
                    <svg class="platform-icon" viewBox="0 0 24 24" fill="#00A4EF"><path d="M0 3.449L9.75 2.1v9.451H0m10.949-9.602L24 0v11.4H10.949M0 12.6h9.75v9.451L0 20.699M10.949 12.6H24V24l-12.9-1.801"/></svg>
                    Windows
                </div>
                <div class="notification-windows">
                    <div class="notification-windows-header">
                        <img src="<?php echo esc_url($icon); ?>" alt="Icon" class="notification-icon" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Crect fill=%22%23667eea%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%22 y=%2250%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2240%22 font-family=%22Arial%22%3E🔔%3C/text%3E%3C/svg%3E'">
                        <div class="notification-site"><?php echo esc_html($site_name); ?></div>
                    </div>
                    <div class="notification-title"><?php echo esc_html($title); ?></div>
                    <div class="notification-message"><?php echo esc_html($message); ?></div>
                </div>
            </div>
            
            <!-- Mobile (iOS/Android) -->
            <div class="preview-card">
                <div class="preview-title">
                    <svg class="platform-icon" viewBox="0 0 24 24" fill="#333"><path d="M17 2H7c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 18H7V4h10v16zM12 17c.55 0 1-.45 1-1s-.45-1-1-1-1 .45-1 1 .45 1 1 1z"/></svg>
                    Mobile (iOS/Android)
                </div>
                <div class="notification-mobile">
                    <div class="notification-mobile-header">
                        <img src="<?php echo esc_url($icon); ?>" alt="Icon" class="notification-icon" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Crect fill=%22%23667eea%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%22 y=%2250%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2240%22 font-family=%22Arial%22%3E🔔%3C/text%3E%3C/svg%3E'">
                        <div class="notification-site"><?php echo esc_html($site_name); ?></div>
                        <div class="notification-time">now</div>
                    </div>
                    <div class="notification-mobile-body">
                        <div class="notification-title"><?php echo esc_html($title); ?></div>
                        <div class="notification-message"><?php echo esc_html($message); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="edit-form">
            <h2 style="margin-bottom: 20px;">✏️ Customize Your Notification</h2>
            <form method="GET">
                <div class="form-group">
                    <label for="title">Notification Title</label>
                    <input type="text" id="title" name="title" value="<?php echo esc_attr($title); ?>" placeholder="Enter notification title...">
                </div>
                
                <div class="form-group">
                    <label for="message">Notification Message</label>
                    <textarea id="message" name="message" placeholder="Enter notification message..."><?php echo esc_textarea($message); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="url">Click Destination URL</label>
                    <input type="url" id="url" name="url" value="<?php echo esc_url($url); ?>" placeholder="https://example.com/article">
                </div>
                
                <div class="form-group">
                    <label for="icon">Icon URL (optional)</label>
                    <input type="url" id="icon" name="icon" value="<?php echo esc_url($icon); ?>" placeholder="https://example.com/icon.png">
                </div>
                
                <button type="submit" class="btn">🔄 Update Preview</button>
            </form>
        </div>
        
        <a href="<?php echo admin_url('admin.php?page=tls-web-push'); ?>" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>
