<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Public-facing support chat bubble view.
 *
 * Variables expected:
 * $accelvia_support_settings — merged settings array
 * $accelvia_support_position — 'left' or 'right' from global CTA settings
 */

$accelvia_support_color    = isset($accelvia_support_settings['chat_color']) ? $accelvia_support_settings['chat_color'] : '#ff5e62';
$accelvia_support_color_2  = isset($accelvia_support_settings['chat_color_2']) ? $accelvia_support_settings['chat_color_2'] : '#ff9966';
$accelvia_support_logo     = isset($accelvia_support_settings['chat_logo']) ? $accelvia_support_settings['chat_logo'] : '';
$accelvia_support_title    = isset($accelvia_support_settings['chat_title']) ? $accelvia_support_settings['chat_title'] : __('Support', 'accelvia-connect-floating-cta');
$accelvia_support_subtitle = isset($accelvia_support_settings['chat_subtitle']) ? $accelvia_support_settings['chat_subtitle'] : __('We typically reply in a few minutes', 'accelvia-connect-floating-cta');
$accelvia_support_pos      = isset($accelvia_support_position) ? $accelvia_support_position : 'right';
$accelvia_support_style    = $accelvia_support_pos === 'left' ? 'left: 20px; bottom: 20px;' : 'right: 20px; bottom: 20px;';
?>

<style>:root { 
    --ac-support-color: <?php echo esc_attr($accelvia_support_color); ?>; 
    --ac-neon-1: <?php echo esc_attr($accelvia_support_color); ?>; 
    --ac-neon-2: <?php echo esc_attr($accelvia_support_color_2); ?>; 
}</style>

<!-- Launcher Wrapper -->
<div id="ac-support-launcher-wrap" class="ac-support-launcher-wrap ac-pos-<?php echo esc_attr($accelvia_support_pos); ?>" style="<?php echo esc_attr($accelvia_support_style); ?>">
    <div class="ac-support-launcher-pill" id="ac-support-launcher-pill">
        <span class="ac-pill-icon">👋</span>
        <span class="ac-pill-text"><?php echo esc_html($accelvia_support_title); ?></span>
        <div class="ac-pill-glow"></div>
    </div>
    <button id="ac-support-launcher" class="ac-support-launcher" aria-label="<?php esc_attr_e('Open support chat', 'accelvia-connect-floating-cta'); ?>">
        <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
    </button>
</div>

<!-- Floating Close Button -->
<button id="ac-support-close-floating" class="ac-support-close-floating ac-pos-<?php echo esc_attr($accelvia_support_pos); ?>" aria-label="<?php esc_attr_e('Close', 'accelvia-connect-floating-cta'); ?>">
    <svg viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
</button>

<!-- Chat Window -->
<div id="ac-support-window" class="ac-support-window ac-pos-<?php echo esc_attr($accelvia_support_pos); ?>">
    <div class="ac-support-neon-bg"></div>

    <!-- Neon Header -->
    <div class="ac-support-neon-header">
        <div class="ac-support-logo">
            <?php if (!empty($accelvia_support_logo)): ?>
                <img src="<?php echo esc_url($accelvia_support_logo); ?>" alt="Logo" style="max-width: 100%; max-height: 100%; border-radius: 14px; object-fit: contain;" />
            <?php else: ?>
                <svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
            <?php endif; ?>
        </div>
        <div class="ac-support-greeting">
            <h2><?php echo esc_html($accelvia_support_title); ?></h2>
            <p><?php echo esc_html($accelvia_support_subtitle); ?></p>
        </div>
    </div>

    <!-- Pre-chat Form -->
    <div class="ac-support-prechat-wrap" id="ac-support-prechat-wrap">
        <div class="ac-support-prechat-card">
            <div class="ac-support-prechat">
                <div>
                    <label><?php esc_html_e('Your Name', 'accelvia-connect-floating-cta'); ?></label>
                    <input type="text" class="ac-support-name" placeholder="<?php esc_attr_e('John Doe', 'accelvia-connect-floating-cta'); ?>" />
                </div>
                <div>
                    <label><?php esc_html_e('Email (optional)', 'accelvia-connect-floating-cta'); ?></label>
                    <input type="email" class="ac-support-email" placeholder="<?php esc_attr_e('john@example.com', 'accelvia-connect-floating-cta'); ?>" />
                </div>
                <button class="ac-support-start-btn">
                    <svg viewBox="0 0 24 24" width="18" height="18" style="fill:currentColor; margin-right: 6px; vertical-align: middle;"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
                    <?php esc_html_e('Start Chat', 'accelvia-connect-floating-cta'); ?>
                </button>
            </div>
            <div class="ac-support-footer-mini">
                <?php esc_html_e('Powered by', 'accelvia-connect-floating-cta'); ?> <a href="https://www.accelviateams.com" target="_blank" rel="noopener noreferrer">Accelvia</a>
            </div>
        </div>
    </div>

    <!-- Chat Body (hidden until session starts) -->
    <div class="ac-support-chat-body" style="display:none; flex:1; flex-direction:column; overflow:hidden; z-index: 2; position: relative;">
        <!-- Active Chat Header -->
        <div class="ac-support-chat-header">
            <h4><?php echo esc_html($accelvia_support_title); ?></h4>
            <p><?php echo esc_html($accelvia_support_subtitle); ?></p>
        </div>

        <!-- Messages -->
        <div class="ac-support-messages"></div>

        <!-- Input Area -->
        <div class="ac-support-input">
            <button class="ac-support-input-btn ac-support-img-btn" title="<?php esc_attr_e('Send Image', 'accelvia-connect-floating-cta'); ?>">
                <svg viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
            </button>
            <button class="ac-support-input-btn ac-support-voice-btn" title="<?php esc_attr_e('Record Voice', 'accelvia-connect-floating-cta'); ?>">
                <svg viewBox="0 0 24 24"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm-1-9c0-.55.45-1 1-1s1 .45 1 1v6c0 .55-.45 1-1 1s-1-.45-1-1V5zm6 6c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
            </button>
            <div class="ac-recording-indicator" style="display:none; flex:1; align-items:center; gap:8px; justify-content:center; color:#ff5e62; font-weight:600;">
                <span class="ac-recording-dot" style="width:10px;height:10px;background:#ff5e62;border-radius:50%;animation:acPulse 1s infinite;"></span>
                <span><?php esc_html_e('Recording...', 'accelvia-connect-floating-cta'); ?></span>
                <span class="ac-recording-timer" style="margin-left:auto;font-family:monospace;font-size:14px;">0:00</span>
            </div>

            <!-- Audio Preview Panel -->
            <div class="ac-audio-preview-panel" style="display:none; flex:1; align-items:center; gap:8px;">
                <button class="ac-support-input-btn ac-audio-delete-btn" style="color:#d63638;" title="<?php esc_attr_e('Delete', 'accelvia-connect-floating-cta'); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                </button>
                <audio controls class="ac-audio-player" style="flex:1; height:36px; min-width:0; max-width:180px; outline:none; border-radius:20px;"></audio>
                <button class="ac-support-input-btn ac-audio-send-btn" style="background:var(--ac-support-color); color:#fff; width:36px; height:36px; border-radius:50%; padding:0; flex-shrink:0;" title="<?php esc_attr_e('Send Voice', 'accelvia-connect-floating-cta'); ?>">
                    <svg viewBox="0 0 24 24" style="fill:currentColor;" width="20" height="20"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </div>

            <input type="text" class="ac-support-text-input" placeholder="<?php esc_attr_e('Type a message...', 'accelvia-connect-floating-cta'); ?>" />
            <button class="ac-support-input-btn ac-support-send" title="<?php esc_attr_e('Send', 'accelvia-connect-floating-cta'); ?>">
                <svg viewBox="0 0 24 24" style="fill:#fff;"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            </button>
        </div>

        <div class="ac-support-footer">
            <?php esc_html_e('Powered by', 'accelvia-connect-floating-cta'); ?> <a href="https://www.accelviateams.com" target="_blank" rel="noopener noreferrer">Accelvia</a>
        </div>
    </div>
</div>
