<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Admin Agents management view.
 */
?>
<div id="ac-agents-wrap">
    <p><?php esc_html_e('Add team members who can receive and respond to support inquiries via email (Path B Magic Links) and/or external apps (Path A).', 'accelvia-connect-floating-cta'); ?></p>
    <p class="description"><?php esc_html_e('The WordPress Admin always receives all notifications. Agents listed here receive additional notifications.', 'accelvia-connect-floating-cta'); ?></p>

    <table class="ac-agents-table">
        <thead>
            <tr>
                <th><?php esc_html_e('Name', 'accelvia-connect-floating-cta'); ?></th>
                <th><?php esc_html_e('Email', 'accelvia-connect-floating-cta'); ?></th>
                <th><?php esc_html_e('Role', 'accelvia-connect-floating-cta'); ?></th>
                <th><?php esc_html_e('Path A Type', 'accelvia-connect-floating-cta'); ?></th>
                <th><?php esc_html_e('Path A Config', 'accelvia-connect-floating-cta'); ?></th>
                <th><?php esc_html_e('Actions', 'accelvia-connect-floating-cta'); ?></th>
            </tr>
        </thead>
        <tbody id="ac-agents-tbody">
            <!-- Populated by JS -->
        </tbody>
    </table>

    <p style="margin-top: 15px;">
        <button type="button" id="ac-add-agent" class="button button-primary"><?php esc_html_e('Add Agent', 'accelvia-connect-floating-cta'); ?></button>
    </p>

    <div style="margin-top: 20px; padding: 15px; background: #f7f7f7; border: 1px solid #e0e0e0; border-radius: 6px;">
        <h4 style="margin-top:0;"><?php esc_html_e('Path A Configuration Guide', 'accelvia-connect-floating-cta'); ?></h4>
        <ul style="list-style: disc; padding-left: 20px; font-size: 13px; color: #555;">
            <li><strong><?php esc_html_e('Telegram:', 'accelvia-connect-floating-cta'); ?></strong> <?php esc_html_e('Enter bot_token|chat_id (e.g. 123456:ABC|987654). Create a bot via @BotFather.', 'accelvia-connect-floating-cta'); ?></li>
            <li><strong><?php esc_html_e('Slack:', 'accelvia-connect-floating-cta'); ?></strong> <?php esc_html_e('Enter your Slack Incoming Webhook URL.', 'accelvia-connect-floating-cta'); ?></li>
            <li><strong><?php esc_html_e('Discord:', 'accelvia-connect-floating-cta'); ?></strong> <?php esc_html_e('Enter your Discord Webhook URL (Server Settings > Integrations > Webhooks).', 'accelvia-connect-floating-cta'); ?></li>
        </ul>
    </div>
</div>
