<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Admin Inbox view — conversation list and reply panel.
 */
?>
<div id="ac-inbox-wrap" class="ac-inbox-wrap">
    <!-- Session List -->
    <div class="ac-inbox-list">
        <div class="ac-inbox-list-header">
            <h3><?php esc_html_e('Conversations', 'accelvia-connect-floating-cta'); ?></h3>
            <select id="ac-inbox-filter" class="ac-inbox-filter">
                <option value=""><?php esc_html_e('All', 'accelvia-connect-floating-cta'); ?></option>
                <option value="open"><?php esc_html_e('Open', 'accelvia-connect-floating-cta'); ?></option>
                <option value="assigned"><?php esc_html_e('Assigned', 'accelvia-connect-floating-cta'); ?></option>
                <option value="closed"><?php esc_html_e('Closed', 'accelvia-connect-floating-cta'); ?></option>
            </select>
        </div>
        <div id="ac-inbox-sessions"></div>
    </div>

    <!-- Conversation Panel -->
    <div class="ac-inbox-conversation">
        <div class="ac-inbox-conv-header" style="display:none;">
            <h3 id="ac-inbox-conv-header-name"></h3>
            <div class="ac-inbox-conv-actions">
                <button type="button" id="ac-inbox-ai-btn" class="button ac-inbox-ai-btn">✨ <?php esc_html_e('AI Draft', 'accelvia-connect-floating-cta'); ?></button>
                <button type="button" id="ac-inbox-close-btn" class="button"><?php esc_html_e('Close', 'accelvia-connect-floating-cta'); ?></button>
                <button type="button" id="ac-inbox-delete-btn" class="button" style="color:#d63638;"><?php esc_html_e('Delete', 'accelvia-connect-floating-cta'); ?></button>
            </div>
        </div>
        <div id="ac-inbox-messages" class="ac-inbox-messages">
            <div class="ac-inbox-empty"><?php esc_html_e('Select a conversation to view messages.', 'accelvia-connect-floating-cta'); ?></div>
        </div>
        <div class="ac-inbox-reply" style="display:none;">
            <input type="text" id="ac-inbox-text" placeholder="<?php esc_attr_e('Type your reply...', 'accelvia-connect-floating-cta'); ?>" />
            <button type="button" id="ac-inbox-send" class="button button-primary"><?php esc_html_e('Send', 'accelvia-connect-floating-cta'); ?></button>
        </div>
    </div>
</div>
