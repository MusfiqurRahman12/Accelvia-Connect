<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Provide an admin area view for the plugin
 */

if (!current_user_can('manage_options')) {
    return;
}

// Fetch existing options
$accelvia_connect_options = get_option('accelvia_connect_buttons', array());

$accelvia_connect_position = isset($accelvia_connect_options['global']['position']) ? $accelvia_connect_options['global']['position'] : 'right';
$accelvia_connect_vertical_position = isset($accelvia_connect_options['global']['vertical_position']) ? $accelvia_connect_options['global']['vertical_position'] : 'bottom';
$accelvia_connect_animation = isset($accelvia_connect_options['global']['animation']) ? $accelvia_connect_options['global']['animation'] : 'bounce';
$accelvia_connect_spacing = isset($accelvia_connect_options['global']['spacing']) ? $accelvia_connect_options['global']['spacing'] : 20;
$accelvia_connect_horizontal_offset = isset($accelvia_connect_options['global']['horizontal_offset']) ? $accelvia_connect_options['global']['horizontal_offset'] : 20;
$accelvia_connect_button_size = isset($accelvia_connect_options['global']['button_size']) ? $accelvia_connect_options['global']['button_size'] : 60;

// Smart Visibility
$accelvia_connect_visibility = isset($accelvia_connect_options['global']['visibility']) ? $accelvia_connect_options['global']['visibility'] : 'everywhere';
$accelvia_connect_exclude_pages = isset($accelvia_connect_options['global']['exclude_pages']) ? $accelvia_connect_options['global']['exclude_pages'] : '';

// Display Triggers
$accelvia_connect_trigger_type = isset($accelvia_connect_options['global']['trigger_type']) ? $accelvia_connect_options['global']['trigger_type'] : 'immediate';
$accelvia_connect_trigger_value = isset($accelvia_connect_options['global']['trigger_value']) ? $accelvia_connect_options['global']['trigger_value'] : 0;

// Analytics
$accelvia_connect_analytics_ga4 = isset($accelvia_connect_options['global']['analytics_ga4']) && $accelvia_connect_options['global']['analytics_ga4'] === '1' ? 'checked' : '';
$accelvia_connect_analytics_meta = isset($accelvia_connect_options['global']['analytics_meta']) && $accelvia_connect_options['global']['analytics_meta'] === '1' ? 'checked' : '';

// Business Hours
$accelvia_connect_business_enabled = isset($accelvia_connect_options['global']['business_hours_enabled']) && $accelvia_connect_options['global']['business_hours_enabled'] === '1' ? 'checked' : '';
$accelvia_connect_business_start = isset($accelvia_connect_options['global']['business_hours_start']) ? $accelvia_connect_options['global']['business_hours_start'] : '09:00';
$accelvia_connect_business_end = isset($accelvia_connect_options['global']['business_hours_end']) ? $accelvia_connect_options['global']['business_hours_end'] : '17:00';
$accelvia_connect_business_days = isset($accelvia_connect_options['global']['business_hours_days']) && is_array($accelvia_connect_options['global']['business_hours_days']) ? $accelvia_connect_options['global']['business_hours_days'] : array();

// Default buttons if none exist
$accelvia_connect_buttons = isset($accelvia_connect_options['buttons']) ? $accelvia_connect_options['buttons'] : array();

if (empty($accelvia_connect_buttons)) {
    $accelvia_connect_buttons = array(
        array(
            'type' => 'whatsapp',
            'link' => '',
            'color' => '#25D366',
            'label' => '',
            'whatsapp_message' => '',
            'hide_mobile' => '0',
            'hide_desktop' => '0'
        )
    );
}
?>

<div class="wrap accelvia-connect-wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <h2 class="nav-tab-wrapper">
        <a href="#tab-buttons" class="nav-tab nav-tab-active"><?php esc_html_e('Buttons Library', 'accelvia-connect-floating-cta'); ?></a>
        <a href="#tab-display" class="nav-tab"><?php esc_html_e('Global Display', 'accelvia-connect-floating-cta'); ?></a>
        <a href="#tab-advanced" class="nav-tab"><?php esc_html_e('Advanced Rules', 'accelvia-connect-floating-cta'); ?></a>
        <a href="#tab-inbox" class="nav-tab"><?php esc_html_e('Inbox', 'accelvia-connect-floating-cta'); ?></a>
        <a href="#tab-agents" class="nav-tab"><?php esc_html_e('Agents', 'accelvia-connect-floating-cta'); ?></a>
        <a href="#tab-support" class="nav-tab"><?php esc_html_e('Support Settings', 'accelvia-connect-floating-cta'); ?></a>
    </h2>

    <form method="post" action="options.php" id="accelvia-connect-form">
        <?php
        settings_fields('accelvia_connect_option_group');
        ?>

        <!-- Tab 2: Global Display -->
        <div id="tab-display" class="ac-tab-content" style="display:none;">
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Horizontal Position', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <select name="accelvia_connect_buttons[global][position]">
                            <option value="right" <?php selected($accelvia_connect_position, 'right'); ?>><?php esc_html_e('Right', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="left" <?php selected($accelvia_connect_position, 'left'); ?>><?php esc_html_e('Left', 'accelvia-connect-floating-cta'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Vertical Position', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <select name="accelvia_connect_buttons[global][vertical_position]">
                            <option value="bottom" <?php selected($accelvia_connect_vertical_position, 'bottom'); ?>><?php esc_html_e('Bottom', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="middle" <?php selected($accelvia_connect_vertical_position, 'middle'); ?>><?php esc_html_e('Middle', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="top" <?php selected($accelvia_connect_vertical_position, 'top'); ?>><?php esc_html_e('Top', 'accelvia-connect-floating-cta'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Hover Animation', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <select name="accelvia_connect_buttons[global][animation]">
                            <option value="none" <?php selected($accelvia_connect_animation, 'none'); ?>><?php esc_html_e('None', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="bounce" <?php selected($accelvia_connect_animation, 'bounce'); ?>><?php esc_html_e('Bounce', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="pulse" <?php selected($accelvia_connect_animation, 'pulse'); ?>><?php esc_html_e('Pulse', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="shake" <?php selected($accelvia_connect_animation, 'shake'); ?>><?php esc_html_e('Shake', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="spin" <?php selected($accelvia_connect_animation, 'spin'); ?>><?php esc_html_e('Spin', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="fade" <?php selected($accelvia_connect_animation, 'fade'); ?>><?php esc_html_e('Fade In Up', 'accelvia-connect-floating-cta'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Vertical Offset (px)', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <input type="number" name="accelvia_connect_buttons[global][spacing]" value="<?php echo esc_attr($accelvia_connect_spacing); ?>" min="0" max="500" />
                        <p class="description"><?php esc_html_e('Distance from the top or bottom edge.', 'accelvia-connect-floating-cta'); ?></p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Horizontal Offset (px)', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <input type="number" name="accelvia_connect_buttons[global][horizontal_offset]" value="<?php echo esc_attr($accelvia_connect_horizontal_offset); ?>" min="0" max="500" />
                        <p class="description"><?php esc_html_e('Distance from the left or right edge.', 'accelvia-connect-floating-cta'); ?></p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Button Size (px)', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <input type="range" name="accelvia_connect_buttons[global][button_size]" value="<?php echo esc_attr($accelvia_connect_button_size); ?>" min="30" max="120" step="2" oninput="this.nextElementSibling.textContent = this.value + 'px'" style="width:200px; vertical-align:middle;" />
                        <span style="font-weight:600; margin-left:8px;"><?php echo esc_html($accelvia_connect_button_size); ?>px</span>
                        <p class="description"><?php esc_html_e('Controls the width and height of each CTA button. Default: 60px.', 'accelvia-connect-floating-cta'); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Tab 3: Advanced Rules -->
        <div id="tab-advanced" class="ac-tab-content" style="display:none;">
            <table class="form-table">
                <tr><th colspan="2"><h3><?php esc_html_e('Smart Visibility', 'accelvia-connect-floating-cta'); ?></h3></th></tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Display On', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <select name="accelvia_connect_buttons[global][visibility]" id="ac-global-visibility">
                            <option value="everywhere" <?php selected($accelvia_connect_visibility, 'everywhere'); ?>><?php esc_html_e('Everywhere', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="homepage" <?php selected($accelvia_connect_visibility, 'homepage'); ?>><?php esc_html_e('Homepage Only', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="exclude_pages" <?php selected($accelvia_connect_visibility, 'exclude_pages'); ?>><?php esc_html_e('Specific Pages (Exclude/Include)', 'accelvia-connect-floating-cta'); ?></option>
                        </select>
                        <div id="ac-exclude-pages-wrap" style="<?php echo esc_attr( $accelvia_connect_visibility !== 'exclude_pages' ? 'display:none;' : '' ); ?> margin-top: 10px;">
                            <label><?php esc_html_e('Comma separated Page IDs to hide from:', 'accelvia-connect-floating-cta'); ?></label><br/>
                            <input type="text" name="accelvia_connect_buttons[global][exclude_pages]" value="<?php echo esc_attr($accelvia_connect_exclude_pages); ?>" placeholder="e.g. 12, 34, 56" />
                        </div>
                    </td>
                </tr>
                <tr><th colspan="2"><hr/><h3><?php esc_html_e('Display Triggers', 'accelvia-connect-floating-cta'); ?></h3></th></tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('When should buttons appear?', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <select name="accelvia_connect_buttons[global][trigger_type]" id="ac-global-trigger">
                            <option value="immediate" <?php selected($accelvia_connect_trigger_type, 'immediate'); ?>><?php esc_html_e('Immediately on load', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="delay" <?php selected($accelvia_connect_trigger_type, 'delay'); ?>><?php esc_html_e('After a time delay', 'accelvia-connect-floating-cta'); ?></option>
                            <option value="scroll" <?php selected($accelvia_connect_trigger_type, 'scroll'); ?>><?php esc_html_e('After scrolling down', 'accelvia-connect-floating-cta'); ?></option>
                        </select>
                        <div id="ac-trigger-value-wrap" style="<?php echo esc_attr( $accelvia_connect_trigger_type === 'immediate' ? 'display:none;' : '' ); ?> margin-top: 10px;">
                            <label id="ac-trigger-label"><?php echo $accelvia_connect_trigger_type === 'scroll' ? esc_html__('Scroll Percentage (%)', 'accelvia-connect-floating-cta') : esc_html__('Delay in seconds', 'accelvia-connect-floating-cta'); ?></label><br/>
                            <input type="number" name="accelvia_connect_buttons[global][trigger_value]" value="<?php echo esc_attr($accelvia_connect_trigger_value); ?>" min="0" max="100" />
                        </div>
                    </td>
                </tr>
                <tr><th colspan="2"><hr/><h3><?php esc_html_e('Analytics & Tracking', 'accelvia-connect-floating-cta'); ?></h3></th></tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Auto-Track Clicks', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <label style="margin-right:15px;"><input type="checkbox" name="accelvia_connect_buttons[global][analytics_ga4]" value="1" <?php echo esc_attr( $accelvia_connect_analytics_ga4 ); ?> /> <?php esc_html_e('Google Analytics (GA4)', 'accelvia-connect-floating-cta'); ?></label>
                        <label><input type="checkbox" name="accelvia_connect_buttons[global][analytics_meta]" value="1" <?php echo esc_attr( $accelvia_connect_analytics_meta ); ?> /> <?php esc_html_e('Meta (Facebook) Pixel', 'accelvia-connect-floating-cta'); ?></label>
                        <p class="description"><?php esc_html_e('Automatically sends click events to GA4/Meta Pixel if tracking scripts are present on the site.', 'accelvia-connect-floating-cta'); ?></p>
                    </td>
                </tr>
                <tr><th colspan="2"><hr/><h3><?php esc_html_e('Business Hours', 'accelvia-connect-floating-cta'); ?></h3></th></tr>
                <tr valign="top">
                    <th scope="row"><?php esc_html_e('Enable Business Hours Filtering', 'accelvia-connect-floating-cta'); ?></th>
                    <td>
                        <label><input type="checkbox" name="accelvia_connect_buttons[global][business_hours_enabled]" id="ac-business-hours-enable" value="1" <?php echo esc_attr( $accelvia_connect_business_enabled ); ?> /> <?php esc_html_e('Only show buttons during certain hours', 'accelvia-connect-floating-cta'); ?></label>
                        
                        <div id="ac-business-hours-wrap" style="<?php echo esc_attr( empty( $accelvia_connect_business_enabled ) ? 'display:none;' : '' ); ?> padding: 15px; background: #fff; color: #1d2327; border: 1px solid #ddd; margin-top: 10px;">
                            <p style="margin-top:0;"><strong><?php esc_html_e('Working Days:', 'accelvia-connect-floating-cta'); ?></strong></p>
                            <div style="display:flex; gap:10px; margin-bottom: 15px; flex-wrap: wrap;">
                                <?php
                                $accelvia_connect_days = array('mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun');
                                foreach ($accelvia_connect_days as $accelvia_connect_day_val => $accelvia_connect_day_label) {
                                    $accelvia_connect_checked = in_array($accelvia_connect_day_val, $accelvia_connect_business_days) ? 'checked' : '';
                                    echo '<label><input type="checkbox" name="accelvia_connect_buttons[global][business_hours_days][]" value="' . esc_attr($accelvia_connect_day_val) . '" ' . esc_attr( $accelvia_connect_checked ) . '> ' . esc_html($accelvia_connect_day_label) . '</label>';
                                }
                                ?>
                            </div>
                            <p style="margin-top:0;"><strong><?php esc_html_e('Working Hours:', 'accelvia-connect-floating-cta'); ?></strong></p>
                            <label><?php esc_html_e('Start Time', 'accelvia-connect-floating-cta'); ?>: <input type="time" name="accelvia_connect_buttons[global][business_hours_start]" value="<?php echo esc_attr($accelvia_connect_business_start); ?>"></label>
                            <label style="margin-left: 15px;"><?php esc_html_e('End Time', 'accelvia-connect-floating-cta'); ?>: <input type="time" name="accelvia_connect_buttons[global][business_hours_end]" value="<?php echo esc_attr($accelvia_connect_business_end); ?>"></label>
                            <p class="description" style="margin-bottom:0;"><?php esc_html_e('Hours are evaluated based on your WordPress Timezone setting.', 'accelvia-connect-floating-cta'); ?></p>
                        </div>
                    </td>
                </tr>

            </table>
        </div>

        <!-- Tab 1: Buttons Library -->
        <div id="tab-buttons" class="ac-tab-content active">
            <p><?php esc_html_e('Drag and drop to reorder buttons. The first button will appear at the top from the bottom of the screen.', 'accelvia-connect-floating-cta'); ?></p>

            <div id="ac-buttons-container">
                <?php
                if (!empty($accelvia_connect_buttons)) {
                    foreach ($accelvia_connect_buttons as $accelvia_connect_index => $accelvia_connect_button):
                        ?>
                        <div class="ac-button-row" data-index="<?php echo esc_attr($accelvia_connect_index); ?>">
                            <div class="ac-button-header">
                                <span class="dashicons dashicons-menu drag-handle"></span>
                                <strong><?php esc_html_e('Button', 'accelvia-connect-floating-cta'); ?> <span class="button-index"><?php echo esc_html($accelvia_connect_index + 1); ?></span></strong>
                                <button type="button" class="button ac-remove-button"><?php esc_html_e('Remove', 'accelvia-connect-floating-cta'); ?></button>
                            </div>
                            <div class="ac-button-body">
                                <div class="ac-field">
                                    <label><?php esc_html_e('Type', 'accelvia-connect-floating-cta'); ?></label>
                                    <select name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][type]">
                                        <option value="whatsapp" <?php selected($accelvia_connect_button['type'], 'whatsapp'); ?>><?php esc_html_e('WhatsApp', 'accelvia-connect-floating-cta'); ?></option>
                                        <option value="call" <?php selected($accelvia_connect_button['type'], 'call'); ?>><?php esc_html_e('Phone / Call', 'accelvia-connect-floating-cta'); ?></option>
                                        <option value="email" <?php selected($accelvia_connect_button['type'], 'email'); ?>><?php esc_html_e('Email', 'accelvia-connect-floating-cta'); ?></option>
                                        <option value="telegram" <?php selected($accelvia_connect_button['type'], 'telegram'); ?>><?php esc_html_e('Telegram', 'accelvia-connect-floating-cta'); ?></option>
                                        <option value="discord" <?php selected($accelvia_connect_button['type'], 'discord'); ?>><?php esc_html_e('Discord', 'accelvia-connect-floating-cta'); ?></option>
                                        <option value="link" <?php selected($accelvia_connect_button['type'], 'link'); ?>><?php esc_html_e('Custom Link', 'accelvia-connect-floating-cta'); ?></option>
                                    </select>
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Link / Number / Email', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][link]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['link']) ? $accelvia_connect_button['link'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('e.g. 1234567890 or https://...', 'accelvia-connect-floating-cta'); ?>" />
                                    <p class="description ac-type-tip ac-tip-whatsapp" <?php echo $accelvia_connect_button['type'] !== 'whatsapp' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Enter the phone number with country code (e.g. 1234567890). No + or spaces needed.', 'accelvia-connect-floating-cta'); ?></p>
                                    <p class="description ac-type-tip ac-tip-call" <?php echo $accelvia_connect_button['type'] !== 'call' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Enter the phone number. It will be formatted as a tel: link automatically.', 'accelvia-connect-floating-cta'); ?></p>
                                    <p class="description ac-type-tip ac-tip-email" <?php echo $accelvia_connect_button['type'] !== 'email' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Enter the email address. It will be formatted as a mailto: link automatically.', 'accelvia-connect-floating-cta'); ?></p>
                                    <p class="description ac-type-tip ac-tip-telegram" <?php echo $accelvia_connect_button['type'] !== 'telegram' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Enter your Telegram username (e.g. @mybot) or a full t.me link. To create a bot or group link, visit https://t.me/BotFather.', 'accelvia-connect-floating-cta'); ?></p>
                                    <p class="description ac-type-tip ac-tip-discord" <?php echo $accelvia_connect_button['type'] !== 'discord' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Paste your Discord invite link (e.g. https://discord.gg/abc123). Go to Server Settings > Invites to create one.', 'accelvia-connect-floating-cta'); ?></p>
                                    <p class="description ac-type-tip ac-tip-link" <?php echo $accelvia_connect_button['type'] !== 'link' ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Enter any URL. The button will open this link in a new tab.', 'accelvia-connect-floating-cta'); ?></p>
                                </div>
                                <div class="ac-field ac-custom-icon-wrap" <?php echo $accelvia_connect_button['type'] !== 'link' ? 'style="display:none;"' : ''; ?>>
                                    <label><?php esc_html_e('Custom Icon', 'accelvia-connect-floating-cta'); ?></label>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <input type="text" class="ac-custom-icon-url" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][custom_icon]"
                                            value="<?php echo esc_attr(isset($accelvia_connect_button['custom_icon']) ? $accelvia_connect_button['custom_icon'] : ''); ?>"
                                            placeholder="<?php esc_attr_e('Icon URL', 'accelvia-connect-floating-cta'); ?>" style="flex:1;" />
                                        <button type="button" class="button ac-upload-icon"><?php esc_html_e('Upload', 'accelvia-connect-floating-cta'); ?></button>
                                        <button type="button" class="button ac-remove-icon" <?php echo empty($accelvia_connect_button['custom_icon']) ? 'style="display:none;"' : ''; ?>><?php esc_html_e('Remove', 'accelvia-connect-floating-cta'); ?></button>
                                    </div>
                                    <?php if (!empty($accelvia_connect_button['custom_icon'])) : ?>
                                        <img src="<?php echo esc_url($accelvia_connect_button['custom_icon']); ?>" class="ac-icon-preview" style="max-width:40px; max-height:40px; margin-top:8px; border-radius:4px; border:1px solid #ccc;" />
                                    <?php else : ?>
                                        <img src="" class="ac-icon-preview" style="max-width:40px; max-height:40px; margin-top:8px; border-radius:4px; border:1px solid #ccc; display:none;" />
                                    <?php endif; ?>
                                    <p class="description"><?php esc_html_e('Upload a custom icon for this button. Recommended: PNG or SVG, 24×24px minimum, 512×512px maximum. Square aspect ratio works best.', 'accelvia-connect-floating-cta'); ?></p>
                                </div>
                                <div class="ac-field ac-lottie-wrap" <?php echo $accelvia_connect_button['type'] !== 'link' ? 'style="display:none;"' : ''; ?>>
                                    <label><?php esc_html_e('Lottie Animation URL', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="url" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][lottie_url]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['lottie_url']) ? $accelvia_connect_button['lottie_url'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('https://assets.lottiefiles.com/.../.lottie', 'accelvia-connect-floating-cta'); ?>" />
                                    <label style="margin-top: 5px; display: inline-block;">
                                        <input type="checkbox" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][lottie_hide_bg]" value="1" <?php echo isset($accelvia_connect_button['lottie_hide_bg']) && $accelvia_connect_button['lottie_hide_bg'] === '1' ? 'checked' : ''; ?> /> 
                                        <?php esc_html_e('Hide button background completely', 'accelvia-connect-floating-cta'); ?>
                                    </label>
                                    <p class="description"><?php esc_html_e('Paste a URL to a .lottie or .json animation file. This overrides the custom icon when set. Browse free animations at lottiefiles.com — copy the "Lottie Animation URL" from any asset page.', 'accelvia-connect-floating-cta'); ?></p>
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Action Label (Tooltip)', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][label]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['label']) ? $accelvia_connect_button['label'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('e.g. Chat with us', 'accelvia-connect-floating-cta'); ?>" />
                                </div>
                                <div class="ac-field ac-whatsapp-msg" <?php echo $accelvia_connect_button['type'] !== 'whatsapp' ? 'style="display:none;"' : ''; ?>>
                                    <label><?php esc_html_e('WhatsApp Pre-filled Message', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][whatsapp_message]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['whatsapp_message']) ? $accelvia_connect_button['whatsapp_message'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('e.g. I am interested in your services', 'accelvia-connect-floating-cta'); ?>" />
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Background Color', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="color"
                                        name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][color]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['color']) ? $accelvia_connect_button['color'] : '#25D366'); ?>" />
                                </div>
                                <div class="ac-field ac-bg-opacity-wrap" <?php echo $accelvia_connect_button['type'] !== 'link' ? 'style="display:none;"' : ''; ?>>
                                    <label><?php esc_html_e('Background Opacity (%)', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="number" 
                                        name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][bg_opacity]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['bg_opacity']) ? $accelvia_connect_button['bg_opacity'] : '100'); ?>" 
                                        min="0" max="100" />
                                    <p class="description"><?php esc_html_e('Applies only to Custom Link CTAs (0 = transparent, 100 = solid).', 'accelvia-connect-floating-cta'); ?></p>
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Notification Badge Text (e.g. "1")', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][badge_text]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['badge_text']) ? $accelvia_connect_button['badge_text'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('Leave empty for no badge', 'accelvia-connect-floating-cta'); ?>" />
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Greeting Bubble Text', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][greeting_text]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['greeting_text']) ? $accelvia_connect_button['greeting_text'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('e.g. Need help?', 'accelvia-connect-floating-cta'); ?>" />
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Visibility', 'accelvia-connect-floating-cta'); ?></label>
                                    <div style="display: flex; gap: 15px; margin-top: 5px;">
                                        <label><input type="checkbox"
                                                name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][hide_mobile]"
                                                value="1" <?php checked(isset($accelvia_connect_button['hide_mobile']) && $accelvia_connect_button['hide_mobile'] === '1' ? '1' : '0', '1'); ?> /> <?php esc_html_e('Hide on Mobile', 'accelvia-connect-floating-cta'); ?></label>
                                        <label><input type="checkbox"
                                                name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][hide_desktop]"
                                                value="1" <?php checked(isset($accelvia_connect_button['hide_desktop']) && $accelvia_connect_button['hide_desktop'] === '1' ? '1' : '0', '1'); ?> /> <?php esc_html_e('Hide on Desktop', 'accelvia-connect-floating-cta'); ?></label>
                                    </div>
                                </div>
                                <div class="ac-field">
                                    <label><?php esc_html_e('Custom CSS Class', 'accelvia-connect-floating-cta'); ?></label>
                                    <input type="text" name="accelvia_connect_buttons[buttons][<?php echo esc_attr($accelvia_connect_index); ?>][custom_class]"
                                        value="<?php echo esc_attr(isset($accelvia_connect_button['custom_class']) ? $accelvia_connect_button['custom_class'] : ''); ?>"
                                        placeholder="<?php esc_attr_e('e.g. my-whatsapp-btn', 'accelvia-connect-floating-cta'); ?>" />
                                    <p class="description"><?php esc_html_e('Add a custom CSS class to target this button individually.', 'accelvia-connect-floating-cta'); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php
                    endforeach;
                }
                ?>
            </div>
            <button type="button" class="button button-primary" id="ac-add-button" style="margin-top: 15px;"><?php esc_html_e('Add New Button', 'accelvia-connect-floating-cta'); ?></button>
        </div>

        <?php submit_button('Save Changes'); ?>
    </form>

    <!-- Tab: Inbox -->
    <div id="tab-inbox" class="ac-tab-content" style="display:none;">
        <?php require_once __DIR__ . '/inbox-page.php'; ?>
    </div>

    <!-- Tab: Agents -->
    <div id="tab-agents" class="ac-tab-content" style="display:none;">
        <?php require_once __DIR__ . '/agents-page.php'; ?>
    </div>

    <!-- Tab: Support Settings -->
    <div id="tab-support" class="ac-tab-content" style="display:none;">
        <?php require_once __DIR__ . '/support-settings-page.php'; ?>
    </div>
</div>

<!-- Template for new button -->
<script type="text/template" id="ac-button-template">
    <div class="ac-button-row" data-index="{{index}}">
        <div class="ac-button-header">
            <span class="dashicons dashicons-menu drag-handle"></span>
            <strong><?php esc_html_e('Button', 'accelvia-connect-floating-cta'); ?> <span class="button-index">{{indexPlusOne}}</span></strong>
            <button type="button" class="button ac-remove-button"><?php esc_html_e('Remove', 'accelvia-connect-floating-cta'); ?></button>
        </div>
        <div class="ac-button-body">
            <div class="ac-field">
                <label><?php esc_html_e('Type', 'accelvia-connect-floating-cta'); ?></label>
                <select name="accelvia_connect_buttons[buttons][{{index}}][type]">
                    <option value="whatsapp"><?php esc_html_e('WhatsApp', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="call"><?php esc_html_e('Phone / Call', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="email"><?php esc_html_e('Email', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="telegram"><?php esc_html_e('Telegram', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="discord"><?php esc_html_e('Discord', 'accelvia-connect-floating-cta'); ?></option>
                    <option value="link"><?php esc_html_e('Custom Link', 'accelvia-connect-floating-cta'); ?></option>
                </select>
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Link / Number / Email', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][link]" value="" placeholder="<?php esc_attr_e('e.g. 1234567890 or https://...', 'accelvia-connect-floating-cta'); ?>" />
                <p class="description ac-type-tip ac-tip-whatsapp"><?php esc_html_e('Enter the phone number with country code (e.g. 1234567890). No + or spaces needed.', 'accelvia-connect-floating-cta'); ?></p>
                <p class="description ac-type-tip ac-tip-call" style="display:none;"><?php esc_html_e('Enter the phone number. It will be formatted as a tel: link automatically.', 'accelvia-connect-floating-cta'); ?></p>
                <p class="description ac-type-tip ac-tip-email" style="display:none;"><?php esc_html_e('Enter the email address. It will be formatted as a mailto: link automatically.', 'accelvia-connect-floating-cta'); ?></p>
                <p class="description ac-type-tip ac-tip-telegram" style="display:none;"><?php esc_html_e('Enter your Telegram username (e.g. @mybot) or a full t.me link. To create a bot or group link, visit https://t.me/BotFather.', 'accelvia-connect-floating-cta'); ?></p>
                <p class="description ac-type-tip ac-tip-discord" style="display:none;"><?php esc_html_e('Paste your Discord invite link (e.g. https://discord.gg/abc123). Go to Server Settings > Invites to create one.', 'accelvia-connect-floating-cta'); ?></p>
                <p class="description ac-type-tip ac-tip-link" style="display:none;"><?php esc_html_e('Enter any URL. The button will open this link in a new tab.', 'accelvia-connect-floating-cta'); ?></p>
            </div>
            <div class="ac-field ac-custom-icon-wrap" style="display:none;">
                <label><?php esc_html_e('Custom Icon', 'accelvia-connect-floating-cta'); ?></label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="text" class="ac-custom-icon-url" name="accelvia_connect_buttons[buttons][{{index}}][custom_icon]" value="" placeholder="<?php esc_attr_e('Icon URL', 'accelvia-connect-floating-cta'); ?>" style="flex:1;" />
                    <button type="button" class="button ac-upload-icon"><?php esc_html_e('Upload', 'accelvia-connect-floating-cta'); ?></button>
                    <button type="button" class="button ac-remove-icon" style="display:none;"><?php esc_html_e('Remove', 'accelvia-connect-floating-cta'); ?></button>
                </div>
                <img src="" class="ac-icon-preview" style="max-width:40px; max-height:40px; margin-top:8px; border-radius:4px; border:1px solid #ccc; display:none;" />
                <p class="description"><?php esc_html_e('Upload a custom icon for this button. Recommended: PNG or SVG, 24×24px minimum, 512×512px maximum. Square aspect ratio works best.', 'accelvia-connect-floating-cta'); ?></p>
            </div>
            <div class="ac-field ac-lottie-wrap" style="display:none;">
                <label><?php esc_html_e('Lottie Animation URL', 'accelvia-connect-floating-cta'); ?></label>
                <input type="url" name="accelvia_connect_buttons[buttons][{{index}}][lottie_url]" value="" placeholder="<?php esc_attr_e('https://assets.lottiefiles.com/.../.lottie', 'accelvia-connect-floating-cta'); ?>" />
                <label style="margin-top: 5px; display: inline-block;">
                    <input type="checkbox" name="accelvia_connect_buttons[buttons][{{index}}][lottie_hide_bg]" value="1" /> 
                    <?php esc_html_e('Hide button background completely', 'accelvia-connect-floating-cta'); ?>
                </label>
                <p class="description"><?php esc_html_e('Paste a URL to a .lottie or .json animation file. This overrides the custom icon when set. Browse free animations at lottiefiles.com — copy the "Lottie Animation URL" from any asset page.', 'accelvia-connect-floating-cta'); ?></p>
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Action Label (Tooltip)', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][label]" value="" placeholder="<?php esc_attr_e('e.g. Chat with us', 'accelvia-connect-floating-cta'); ?>" />
            </div>
            <div class="ac-field ac-whatsapp-msg">
                <label><?php esc_html_e('WhatsApp Pre-filled Message', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][whatsapp_message]" value="" placeholder="<?php esc_attr_e('e.g. I am interested in your services', 'accelvia-connect-floating-cta'); ?>" />
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Background Color', 'accelvia-connect-floating-cta'); ?></label>
                <input type="color" name="accelvia_connect_buttons[buttons][{{index}}][color]" value="#25D366" />
            </div>
            <div class="ac-field ac-bg-opacity-wrap" style="display:none;">
                <label><?php esc_html_e('Background Opacity (%)', 'accelvia-connect-floating-cta'); ?></label>
                <input type="number" name="accelvia_connect_buttons[buttons][{{index}}][bg_opacity]" value="100" min="0" max="100" />
                <p class="description"><?php esc_html_e('Applies only to Custom Link CTAs (0 = transparent, 100 = solid).', 'accelvia-connect-floating-cta'); ?></p>
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Notification Badge Text (e.g. "1")', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][badge_text]" value="" placeholder="<?php esc_attr_e('Leave empty for no badge', 'accelvia-connect-floating-cta'); ?>" />
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Greeting Bubble Text', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][greeting_text]" value="" placeholder="<?php esc_attr_e('e.g. Need help?', 'accelvia-connect-floating-cta'); ?>" />
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Visibility', 'accelvia-connect-floating-cta'); ?></label>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <label><input type="checkbox" name="accelvia_connect_buttons[buttons][{{index}}][hide_mobile]" value="1" /> <?php esc_html_e('Hide on Mobile', 'accelvia-connect-floating-cta'); ?></label>
                    <label><input type="checkbox" name="accelvia_connect_buttons[buttons][{{index}}][hide_desktop]" value="1" /> <?php esc_html_e('Hide on Desktop', 'accelvia-connect-floating-cta'); ?></label>
                </div>
            </div>
            <div class="ac-field">
                <label><?php esc_html_e('Custom CSS Class', 'accelvia-connect-floating-cta'); ?></label>
                <input type="text" name="accelvia_connect_buttons[buttons][{{index}}][custom_class]" value="" placeholder="<?php esc_attr_e('e.g. my-whatsapp-btn', 'accelvia-connect-floating-cta'); ?>" />
                <p class="description"><?php esc_html_e('Add a custom CSS class to target this button individually.', 'accelvia-connect-floating-cta'); ?></p>
            </div>
        </div>
    </div>
</script>