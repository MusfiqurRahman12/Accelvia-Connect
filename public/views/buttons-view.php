<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Provide a public-facing view for the plugin
 */

$accelvia_connect_options = get_option('accelvia_connect_buttons', array());

if (empty($accelvia_connect_options) || empty($accelvia_connect_options['buttons'])) {
    return;
}

$accelvia_connect_buttons = $accelvia_connect_options['buttons'];
$accelvia_connect_global_position = isset($accelvia_connect_options['global']['position']) ? $accelvia_connect_options['global']['position'] : 'right';
$accelvia_connect_global_vertical = isset($accelvia_connect_options['global']['vertical_position']) ? $accelvia_connect_options['global']['vertical_position'] : 'bottom';
$accelvia_connect_global_animation = isset($accelvia_connect_options['global']['animation']) ? $accelvia_connect_options['global']['animation'] : 'bounce';
$accelvia_connect_global_spacing = isset($accelvia_connect_options['global']['spacing']) ? intval($accelvia_connect_options['global']['spacing']) : 20;
$accelvia_connect_global_h_offset = isset($accelvia_connect_options['global']['horizontal_offset']) ? $accelvia_connect_options['global']['horizontal_offset'] : 20;
$accelvia_connect_button_size = isset($accelvia_connect_options['global']['button_size']) ? $accelvia_connect_options['global']['button_size'] : 60;

// Reverse the buttons array so the first button is at the bottom when stacked
$accelvia_connect_buttons = array_reverse($accelvia_connect_buttons);

$accelvia_connect_container_classes = array(
    'ac-buttons-container',
    'ac-position-' . esc_attr($accelvia_connect_global_position),
    'ac-vposition-' . esc_attr($accelvia_connect_global_vertical),
    'ac-animation-' . esc_attr($accelvia_connect_global_animation)
);

// Build inline styles for dynamic positioning
$accelvia_connect_inline_styles = array();

// Horizontal offset
$accelvia_connect_inline_styles[] = esc_attr($accelvia_connect_global_position) . ': ' . esc_attr($accelvia_connect_global_h_offset) . 'px';

// Vertical offset based on vertical position
if ($accelvia_connect_global_vertical === 'top') {
    $accelvia_connect_inline_styles[] = 'top: ' . esc_attr($accelvia_connect_global_spacing) . 'px';
} elseif ($accelvia_connect_global_vertical === 'middle') {
    $accelvia_connect_inline_styles[] = 'top: 50%';
    $accelvia_connect_inline_styles[] = 'transform: translateY(-50%)';
} else {
    $accelvia_connect_inline_styles[] = 'bottom: ' . esc_attr($accelvia_connect_global_spacing) . 'px';
}

?>
<div class="<?php echo esc_attr(implode(' ', $accelvia_connect_container_classes)); ?>"
    style="<?php echo esc_attr(implode('; ', $accelvia_connect_inline_styles)); ?>">
    <?php $accelvia_connect_btn_counter = 0; ?>
    <?php foreach ($accelvia_connect_buttons as $accelvia_connect_button):
        $accelvia_connect_btn_counter++;
        $accelvia_connect_type = isset($accelvia_connect_button['type']) ? $accelvia_connect_button['type'] : 'link';
        $accelvia_connect_link = isset($accelvia_connect_button['link']) ? $accelvia_connect_button['link'] : '#';
        $accelvia_connect_color = isset($accelvia_connect_button['color']) ? $accelvia_connect_button['color'] : '#25D366';
        $accelvia_connect_label = isset($accelvia_connect_button['label']) ? $accelvia_connect_button['label'] : '';
        $accelvia_connect_whatsapp_message = isset($accelvia_connect_button['whatsapp_message']) ? $accelvia_connect_button['whatsapp_message'] : '';
        $accelvia_connect_hide_mobile = isset($accelvia_connect_button['hide_mobile']) && $accelvia_connect_button['hide_mobile'] === '1';
        $accelvia_connect_hide_desktop = isset($accelvia_connect_button['hide_desktop']) && $accelvia_connect_button['hide_desktop'] === '1';
        $accelvia_connect_badge_text = isset($accelvia_connect_button['badge_text']) ? $accelvia_connect_button['badge_text'] : '';
        $accelvia_connect_greeting_text = isset($accelvia_connect_button['greeting_text']) ? $accelvia_connect_button['greeting_text'] : '';
        $accelvia_connect_bg_opacity = isset($accelvia_connect_button['bg_opacity']) ? intval($accelvia_connect_button['bg_opacity']) : 100;
        $accelvia_connect_lottie_url = isset($accelvia_connect_button['lottie_url']) ? $accelvia_connect_button['lottie_url'] : '';
        $accelvia_connect_lottie_hide_bg = isset($accelvia_connect_button['lottie_hide_bg']) && $accelvia_connect_button['lottie_hide_bg'] === '1' && !empty($accelvia_connect_lottie_url);

        // Custom RGBA Background style
        $accelvia_connect_bg_style = esc_attr($accelvia_connect_color);
        if ($accelvia_connect_type === 'link' && $accelvia_connect_bg_opacity >= 0 && $accelvia_connect_bg_opacity < 100) {
            $accelvia_connect_hex = ltrim($accelvia_connect_color, '#');
            if (strlen($accelvia_connect_hex) === 3) {
                $accelvia_connect_hex = $accelvia_connect_hex[0] . $accelvia_connect_hex[0] . $accelvia_connect_hex[1] . $accelvia_connect_hex[1] . $accelvia_connect_hex[2] . $accelvia_connect_hex[2];
            }
            if (strlen($accelvia_connect_hex) === 6) {
                $accelvia_connect_r = hexdec(substr($accelvia_connect_hex, 0, 2));
                $accelvia_connect_g = hexdec(substr($accelvia_connect_hex, 2, 2));
                $accelvia_connect_b = hexdec(substr($accelvia_connect_hex, 4, 2));
                $accelvia_connect_bg_style = 'rgba(' . $accelvia_connect_r . ',' . $accelvia_connect_g . ',' . $accelvia_connect_b . ',' . ($accelvia_connect_bg_opacity / 100) . ')';
            }
        }

        // Lottie Hide Background Style Override
        $accelvia_connect_lottie_override_css = '';
        $accelvia_connect_lottie_inner_size = '60%';
        if ($accelvia_connect_lottie_hide_bg) {
            $accelvia_connect_bg_style = 'transparent !important';
            $accelvia_connect_lottie_override_css = 'box-shadow: none !important; border: none !important;';
            $accelvia_connect_lottie_inner_size = '100%';
        }

        $accelvia_connect_btn_classes = array('ac-button', 'ac-type-' . esc_attr($accelvia_connect_type));
        if ($accelvia_connect_hide_mobile) {
            $accelvia_connect_btn_classes[] = 'ac-hide-mobile';
        }
        if ($accelvia_connect_hide_desktop) {
            $accelvia_connect_btn_classes[] = 'ac-hide-desktop';
        }
        // Add numbered class for individual targeting
        $accelvia_connect_btn_classes[] = 'ac-button-' . $accelvia_connect_btn_counter;
        // Add custom CSS class if set
        $accelvia_connect_custom_class = isset($accelvia_connect_button['custom_class']) ? $accelvia_connect_button['custom_class'] : '';
        if (!empty($accelvia_connect_custom_class)) {
            $accelvia_connect_btn_classes[] = esc_attr($accelvia_connect_custom_class);
        }
        // Flag when both greeting bubble and tooltip label are active
        if (!empty($accelvia_connect_greeting_text) && !empty($accelvia_connect_label)) {
            $accelvia_connect_btn_classes[] = 'ac-has-greeting';
        }

        // Handle specific link formatting
        $accelvia_connect_href = esc_url($accelvia_connect_link);
        if ($accelvia_connect_type === 'whatsapp') {
            // Clean number and add wa.me format if it's just a number
            $accelvia_connect_clean_number = preg_replace('/[^0-9]/', '', $accelvia_connect_link);
            if (!empty($accelvia_connect_clean_number) && strpos($accelvia_connect_link, 'http') === false) {
                $accelvia_connect_href = 'https://wa.me/' . $accelvia_connect_clean_number;
                if (!empty($accelvia_connect_whatsapp_message)) {
                    $accelvia_connect_href .= '?text=' . urlencode($accelvia_connect_whatsapp_message);
                }
            }
        } elseif ($accelvia_connect_type === 'call') {
            $accelvia_connect_href = 'tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $accelvia_connect_link));
        } elseif ($accelvia_connect_type === 'email') {
            if (strpos($accelvia_connect_link, 'mailto:') === false) {
                $accelvia_connect_href = 'mailto:' . sanitize_email($accelvia_connect_link);
            }
        } elseif ($accelvia_connect_type === 'telegram') {
            if (strpos($accelvia_connect_link, 'http') === false && strpos($accelvia_connect_link, 't.me') === false) {
                $accelvia_connect_clean = ltrim($accelvia_connect_link, '@');
                $accelvia_connect_href = 'https://t.me/' . sanitize_text_field($accelvia_connect_clean);
            }
        } elseif ($accelvia_connect_type === 'discord') {
            $accelvia_connect_href = esc_url($accelvia_connect_link);
        }

        // SVG Icons
        $accelvia_connect_icon_svg = '';
        $accelvia_connect_custom_icon = '';
        if ($accelvia_connect_type === 'whatsapp') {
            $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
        } elseif ($accelvia_connect_type === 'call') {
            $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/></svg>';
        } elseif ($accelvia_connect_type === 'email') {
            $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>';
        } elseif ($accelvia_connect_type === 'telegram') {
            $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>';
        } elseif ($accelvia_connect_type === 'discord') {
            $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M20.317 4.3698a19.7913 19.7913 0 00-4.8851-1.5152.0741.0741 0 00-.0785.0371c-.211.3753-.4447.8648-.6083 1.2495-1.8447-.2762-3.68-.2762-5.4868 0-.1636-.3933-.4058-.8742-.6177-1.2495a.077.077 0 00-.0785-.037 19.7363 19.7363 0 00-4.8852 1.515.0699.0699 0 00-.0321.0277C.5334 9.0458-.319 13.5799.0992 18.0578a.0824.0824 0 00.0312.0561c2.0528 1.5076 4.0413 2.4228 5.9929 3.0294a.0777.0777 0 00.0842-.0276c.4616-.6304.8731-1.2952 1.226-1.9942a.076.076 0 00-.0416-.1057c-.6528-.2476-1.2743-.5495-1.8722-.8923a.077.077 0 01-.0076-.1277c.1258-.0943.2517-.1923.3718-.2914a.0743.0743 0 01.0776-.0105c3.9278 1.7933 8.18 1.7933 12.0614 0a.0739.0739 0 01.0785.0095c.1202.099.246.1981.3728.2924a.077.077 0 01-.0066.1276 12.2986 12.2986 0 01-1.873.8914.0766.0766 0 00-.0407.1067c.3604.698.7719 1.3628 1.225 1.9932a.076.076 0 00.0842.0286c1.961-.6067 3.9495-1.5219 6.0023-3.0294a.077.077 0 00.0313-.0552c.5004-5.177-.8382-9.6739-3.5485-13.6604a.061.061 0 00-.0312-.0286zM8.02 15.3312c-1.1825 0-2.1569-1.0857-2.1569-2.419 0-1.3332.9555-2.4189 2.157-2.4189 1.2108 0 2.1757 1.0952 2.1568 2.419 0 1.3332-.9555 2.4189-2.1569 2.4189zm7.9748 0c-1.1825 0-2.1569-1.0857-2.1569-2.419 0-1.3332.9554-2.4189 2.1569-2.4189 1.2108 0 2.1757 1.0952 2.1568 2.419 0 1.3332-.946 2.4189-2.1568 2.4189z"/></svg>';
        } else {
            // Custom Link type: check Lottie > Custom Icon > Default SVG
            $accelvia_connect_custom_icon = isset($accelvia_connect_button['custom_icon']) ? $accelvia_connect_button['custom_icon'] : '';
            if (!empty($accelvia_connect_lottie_url)) {
                $accelvia_connect_icon_svg = '';
            } elseif (!empty($accelvia_connect_custom_icon)) {
                $accelvia_connect_icon_svg = '';
            } else {
                $accelvia_connect_icon_svg = '<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/></svg>';
            }
        }
        // Aria Labels
        $accelvia_connect_aria_label = '';
        if ($accelvia_connect_type === 'whatsapp') {
            $accelvia_connect_aria_label = esc_attr__('Contact us on WhatsApp', 'accelvia-connect-floating-cta');
        } elseif ($accelvia_connect_type === 'call') {
            $accelvia_connect_aria_label = esc_attr__('Call us', 'accelvia-connect-floating-cta');
        } elseif ($accelvia_connect_type === 'email') {
            $accelvia_connect_aria_label = esc_attr__('Email us', 'accelvia-connect-floating-cta');
        } elseif ($accelvia_connect_type === 'telegram') {
            $accelvia_connect_aria_label = esc_attr__('Chat on Telegram', 'accelvia-connect-floating-cta');
        } elseif ($accelvia_connect_type === 'discord') {
            $accelvia_connect_aria_label = esc_attr__('Join our Discord', 'accelvia-connect-floating-cta');
        } else {
            $accelvia_connect_aria_label = esc_attr__('Visit Link', 'accelvia-connect-floating-cta');
        }
        ?>
        <a href="<?php echo esc_url($accelvia_connect_href); ?>" class="<?php echo esc_attr(implode(' ', $accelvia_connect_btn_classes)); ?>"
            style="background-color: <?php echo esc_attr($accelvia_connect_bg_style); ?>; width: <?php echo esc_attr($accelvia_connect_button_size); ?>px; height: <?php echo esc_attr($accelvia_connect_button_size); ?>px; <?php echo esc_attr($accelvia_connect_lottie_override_css); ?>" target="_blank" rel="noopener noreferrer"
            aria-label="<?php echo esc_attr($accelvia_connect_aria_label); ?>" data-type="<?php echo esc_attr($accelvia_connect_type); ?>">
            <?php if (!empty($accelvia_connect_greeting_text)) : ?>
                <span class="ac-greeting-bubble"><?php echo esc_html($accelvia_connect_greeting_text); ?></span>
            <?php endif; ?>
            <?php if (!empty($accelvia_connect_badge_text)) : ?>
                <span class="ac-badge"><?php echo esc_html($accelvia_connect_badge_text); ?></span>
            <?php endif; ?>
            <?php if (!empty($accelvia_connect_lottie_url)) : ?>
                <dotlottie-player src="<?php echo esc_url($accelvia_connect_lottie_url); ?>" background="transparent" speed="1" style="width:<?php echo esc_attr($accelvia_connect_lottie_inner_size); ?>; height:<?php echo esc_attr($accelvia_connect_lottie_inner_size); ?>;" loop autoplay></dotlottie-player>
            <?php elseif (!empty($accelvia_connect_custom_icon)) : ?>
                <img src="<?php echo esc_url($accelvia_connect_custom_icon); ?>" alt="" style="width:60%; height:60%; object-fit:contain; border-radius:0;" />
            <?php else : ?>
                <?php echo wp_kses($accelvia_connect_icon_svg, array('svg' => array('viewbox' => true, 'width' => true, 'height' => true, 'fill' => true), 'path' => array('d' => true))); ?>
            <?php endif; ?>
            <?php if (!empty($accelvia_connect_label)) : ?>
                <span class="ac-button-label"><?php echo esc_html($accelvia_connect_label); ?></span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>