<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Support System Settings view.
 */
?>
<div id="ac-support-settings-wrap" class="ac-support-settings-form">
    <table class="form-table">
        <tr>
            <th colspan="2"><h3><?php esc_html_e('General', 'accelvia-connect-floating-cta'); ?></h3></th>
        </tr>
        <tr>
            <th><?php esc_html_e('Enable Support Chat', 'accelvia-connect-floating-cta'); ?></th>
            <td><label><input type="checkbox" id="ac-ss-enabled" /> <?php esc_html_e('Show support chat bubble on the website', 'accelvia-connect-floating-cta'); ?></label></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Data Retention (days)', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <input type="number" id="ac-ss-retention" min="1" max="90" value="3" style="width:80px;" />
                <p class="description"><?php esc_html_e('Conversations and media files older than this will be automatically deleted.', 'accelvia-connect-floating-cta'); ?></p>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e('Chat Window Title', 'accelvia-connect-floating-cta'); ?></th>
            <td><input type="text" id="ac-ss-title" class="regular-text" /></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Chat Window Subtitle', 'accelvia-connect-floating-cta'); ?></th>
            <td><input type="text" id="ac-ss-subtitle" class="regular-text" /></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Primary Gradient Color', 'accelvia-connect-floating-cta'); ?></th>
            <td><input type="color" id="ac-ss-color" value="#ff5e62" /></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Secondary Gradient Color', 'accelvia-connect-floating-cta'); ?></th>
            <td><input type="color" id="ac-ss-color-2" value="#ff9966" /></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Custom Logo Image', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <div style="display:flex; align-items:center; gap:10px;">
                    <img id="ac-ss-logo-preview" src="" style="width:50px; height:50px; object-fit:contain; border-radius:8px; background:#f0f0f0; display:none;" />
                    <input type="hidden" id="ac-ss-logo" value="" />
                    <button type="button" id="ac-ss-logo-upload" class="button"><?php esc_html_e('Upload Logo', 'accelvia-connect-floating-cta'); ?></button>
                    <button type="button" id="ac-ss-logo-remove" class="button" style="display:none; color:#d63638; border-color:#d63638;"><?php esc_html_e('Remove', 'accelvia-connect-floating-cta'); ?></button>
                </div>
                <p class="description"><?php esc_html_e('Upload a square logo (e.g., 100x100px PNG) to display at the top of the chat window.', 'accelvia-connect-floating-cta'); ?></p>
            </td>
        </tr>

        <tr><th colspan="2"><hr /><h3><?php esc_html_e('AI Auto-Responder (Free — Google Gemini)', 'accelvia-connect-floating-cta'); ?></h3></th></tr>
        <tr>
            <th><?php esc_html_e('Enable AI', 'accelvia-connect-floating-cta'); ?></th>
            <td><label><input type="checkbox" id="ac-ss-ai-enabled" /> <?php esc_html_e('Use Google Gemini to assist with replies', 'accelvia-connect-floating-cta'); ?></label></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Gemini API Key', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <input type="password" id="ac-ss-ai-key" class="regular-text" placeholder="<?php esc_attr_e('AIza...', 'accelvia-connect-floating-cta'); ?>" />
                <p class="description"><?php
                    printf(
                        /* translators: %s: Google AI Studio URL */
                        esc_html__('Get a free API key at %s', 'accelvia-connect-floating-cta'),
                        '<a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener noreferrer">Google AI Studio</a>'
                    );
                ?></p>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e('Knowledge Base', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <textarea id="ac-ss-ai-kb" rows="6" class="large-text" placeholder="<?php esc_attr_e('Paste your FAQ, business info, product details here. The AI will use this to answer questions.', 'accelvia-connect-floating-cta'); ?>"></textarea>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e('Response Style', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <select id="ac-ss-ai-style">
                    <option value="professional"><?php esc_html_e('Professional', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="friendly"><?php esc_html_e('Friendly', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="concise"><?php esc_html_e('Short & Concise', 'accelvia-connect-floating-cta'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e('Auto-Reply Mode', 'accelvia-connect-floating-cta'); ?></th>
            <td>
                <label><input type="checkbox" id="ac-ss-ai-auto" /> <?php esc_html_e('Automatically send AI replies without human review', 'accelvia-connect-floating-cta'); ?></label>
                <p class="description"><?php esc_html_e('When disabled, you can generate AI draft suggestions from the Inbox with one click.', 'accelvia-connect-floating-cta'); ?></p>
            </td>
        </tr>
    </table>

    <p>
        <button id="ac-save-support-settings" class="button button-primary"><?php esc_html_e('Save Settings', 'accelvia-connect-floating-cta'); ?></button>
    </p>
</div>
