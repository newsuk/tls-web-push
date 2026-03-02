<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tls-web-push-admin">
    <h1>Send Push Notification</h1>
    
    <div class="tls-send-form">
        <form id="tls-send-notification-form">
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="notification-title">Title *</label>
                    </th>
                    <td>
                        <input type="text" id="notification-title" name="title" class="regular-text" required />
                        <p class="description">The main heading of the notification</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="notification-message">Message *</label>
                    </th>
                    <td>
                        <textarea id="notification-message" name="message" rows="4" class="large-text" required></textarea>
                        <p class="description">The body text of the notification</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="notification-url">URL</label>
                    </th>
                    <td>
                        <input type="url" id="notification-url" name="url" class="regular-text" value="<?php echo home_url(); ?>" />
                        <p class="description">Where users will be taken when they click the notification</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="notification-icon">Icon URL</label>
                    </th>
                    <td>
                        <input type="url" id="notification-icon" name="icon" class="regular-text" />
                        <button type="button" class="button" id="upload-icon-button">Upload Icon</button>
                        <p class="description">Icon image for the notification (recommended: 192x192px)</p>
                    </td>
                </tr>
            </table>
            
            <div class="tls-notification-preview">
                <h3>Preview</h3>
                <div class="tls-preview-box">
                    <div class="tls-preview-notification">
                        <img id="preview-icon" src="" alt="" style="display:none;" />
                        <div class="tls-preview-content">
                            <div id="preview-title" class="tls-preview-title">Your notification title</div>
                            <div id="preview-message" class="tls-preview-message">Your notification message will appear here</div>
                            <div class="tls-preview-site"><?php echo parse_url(home_url(), PHP_URL_HOST); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <p class="submit">
                <button type="submit" class="button button-primary button-large" id="send-notification-btn">
                    <span class="dashicons dashicons-megaphone"></span>
                    Send to All Subscribers
                </button>
                <span class="spinner"></span>
            </p>
            
            <div id="send-result" style="display:none;"></div>
        </form>
        
        <div class="tls-send-templates">
            <h3>Quick Templates</h3>
            <div class="tls-templates-grid">
                <div class="tls-template-card" data-template="weekly-article">
                    <h4>New Weekly Article</h4>
                    <p>Notify subscribers about your Thursday article</p>
                    <button type="button" class="button">Use Template</button>
                </div>
                
                <div class="tls-template-card" data-template="special-offer">
                    <h4>Special Offer</h4>
                    <p>Promote a limited-time offer</p>
                    <button type="button" class="button">Use Template</button>
                </div>
                
                <div class="tls-template-card" data-template="new-product">
                    <h4>New Product Pack</h4>
                    <p>Announce a new product or pack</p>
                    <button type="button" class="button">Use Template</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/template" id="template-weekly-article">
{
    "title": "New Article: [Article Title]",
    "message": "This week's article is now live! Click to read more.",
    "url": "<?php echo home_url(); ?>/your-article-url"
}
</script>

<script type="text/template" id="template-special-offer">
{
    "title": "Special Offer - Limited Time!",
    "message": "Don't miss out on this exclusive offer. Save [X]% today!",
    "url": "<?php echo home_url(); ?>/offers"
}
</script>

<script type="text/template" id="template-new-product">
{
    "title": "New Product Pack Available!",
    "message": "Check out our latest product pack with exclusive content.",
    "url": "<?php echo home_url(); ?>/products"
}
</script>
