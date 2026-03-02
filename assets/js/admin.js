/**
 * Admin JavaScript for TLS Web Push
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Send notification form
        $('#tls-send-notification-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $button = $('#send-notification-btn');
            const $spinner = $form.find('.spinner');
            const $result = $('#send-result');
            
            // Disable button and show spinner
            $button.prop('disabled', true);
            $spinner.addClass('is-active');
            $result.hide();
            
            const formData = {
                action: 'tls_send_push_notification',
                nonce: tlsWebPush.nonce,
                title: $('#notification-title').val(),
                message: $('#notification-message').val(),
                url: $('#notification-url').val(),
                icon: $('#notification-icon').val()
            };
            
            $.post(tlsWebPush.ajaxUrl, formData)
                .done(function(response) {
                    if (response.success) {
                        const data = response.data;
                        $result.html(`
                            <div class="notice notice-success">
                                <p>
                                    <strong>Notification sent successfully!</strong><br>
                                    Sent: ${data.sent} | Failed: ${data.failed} | Total: ${data.total}
                                </p>
                            </div>
                        `).show();
                        
                        // Clear form
                        $form[0].reset();
                        $('#notification-url').val(window.location.origin);
                        updatePreview();
                    } else {
                        $result.html(`
                            <div class="notice notice-error">
                                <p>Error: ${response.data || 'Unknown error occurred'}</p>
                            </div>
                        `).show();
                    }
                })
                .fail(function() {
                    $result.html(`
                        <div class="notice notice-error">
                            <p>Failed to send notification. Please try again.</p>
                        </div>
                    `).show();
                })
                .always(function() {
                    $button.prop('disabled', false);
                    $spinner.removeClass('is-active');
                });
        });
        
        // Live preview update
        function updatePreview() {
            const title = $('#notification-title').val() || 'Your notification title';
            const message = $('#notification-message').val() || 'Your notification message will appear here';
            const icon = $('#notification-icon').val();
            
            $('#preview-title').text(title);
            $('#preview-message').text(message);
            
            if (icon) {
                $('#preview-icon').attr('src', icon).show();
            } else {
                $('#preview-icon').hide();
            }
        }
        
        $('#notification-title, #notification-message, #notification-icon').on('input', updatePreview);
        
        // Template buttons
        $('.tls-template-card button').on('click', function() {
            const templateType = $(this).closest('.tls-template-card').data('template');
            const templateScript = $('#template-' + templateType);
            
            if (templateScript.length) {
                try {
                    const templateData = JSON.parse(templateScript.html());
                    $('#notification-title').val(templateData.title);
                    $('#notification-message').val(templateData.message);
                    $('#notification-url').val(templateData.url);
                    updatePreview();
                } catch (e) {
                    console.error('Failed to parse template:', e);
                }
            }
        });
        
        // Media uploader for icon
        let mediaUploader;
        
        $('#upload-icon-button').on('click', function(e) {
            e.preventDefault();
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: 'Select Notification Icon',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                const attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#notification-icon').val(attachment.url);
                updatePreview();
            });
            
            mediaUploader.open();
        });
        
        // Export CSV button
        $('#export-csv-btn').on('click', function() {
            // This would be enhanced with actual data export
            alert('CSV export feature - This would download analytics data');
        });
        
        // Initialize tooltips (if you're using them)
        if ($.fn.tooltip) {
            $('[data-tooltip]').tooltip();
        }
        
    });
    
})(jQuery);
