<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Path B: Mobile-friendly magic link reply page.
 * Loaded via template_redirect when ?accelvia_support=reply&token=XYZ is accessed.
 * $session is available from the controller.
 */

$accelvia_rp_settings = wp_parse_args(get_option('accelvia_connect_support_settings', array()), array(
    'chat_color' => '#0073aa',
    'chat_title' => get_bloginfo('name') . ' Support',
));

$accelvia_rp_color = esc_attr($accelvia_rp_settings['chat_color']);
$accelvia_rp_token = isset($_GET['token']) ? sanitize_text_field(wp_unslash($_GET['token'])) : '';
$accelvia_rp_nonce = wp_create_nonce('accelvia_support_magic_nonce');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html($accelvia_rp_settings['chat_title']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f0f2f5;
            color: #333;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .rp-header {
            background: <?php echo $accelvia_rp_color; ?>;
            color: #fff;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .rp-header h1 { font-size: 18px; font-weight: 700; }
        .rp-header .rp-visitor-info { font-size: 13px; opacity: 0.85; }
        .rp-status {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;
            text-transform: uppercase;
        }
        .rp-status-open { background: rgba(255,255,255,0.2); }
        .rp-status-closed { background: rgba(0,0,0,0.2); }
        .rp-messages {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .rp-msg {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.5;
            word-wrap: break-word;
        }
        .rp-msg-visitor {
            align-self: flex-start;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }
        .rp-msg-agent {
            align-self: flex-end;
            background: <?php echo $accelvia_rp_color; ?>;
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .rp-msg-ai {
            align-self: flex-end;
            background: #e8eaf6;
            color: #333;
            border-bottom-right-radius: 4px;
        }
        .rp-msg-sender { font-size: 11px; font-weight: 600; opacity: 0.7; margin-bottom: 3px; }
        .rp-msg-time { font-size: 10px; opacity: 0.5; margin-top: 3px; text-align: right; }
        .rp-msg img { max-width: 100%; border-radius: 8px; margin-top: 4px; }
        .rp-msg audio { width: 100%; margin-top: 4px; }
        .rp-input {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e0e0e0;
        }
        .rp-input input[type="text"] {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 20px;
            font-size: 14px;
            outline: none;
        }
        .rp-input input:focus { border-color: <?php echo $accelvia_rp_color; ?>; }
        .rp-input input[type="text"]::placeholder { color: #aaa; }
        .rp-input-name {
            flex: 0 0 auto;
            width: 120px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
        }
        .rp-send-btn {
            background: <?php echo $accelvia_rp_color; ?>;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .rp-send-btn:hover { opacity: 0.85; }
        .rp-send-btn svg { width: 20px; height: 20px; fill: #fff; }
        .rp-footer {
            text-align: center;
            padding: 8px;
            font-size: 11px;
            color: #999;
            background: #fafafa;
        }
        .rp-footer a { color: #777; text-decoration: none; }
    </style>
</head>
<body>
    <div class="rp-header">
        <div>
            <h1><?php echo esc_html($accelvia_rp_settings['chat_title']); ?></h1>
            <div class="rp-visitor-info" id="rp-visitor-info"></div>
        </div>
        <span class="rp-status rp-status-open" id="rp-status"></span>
    </div>

    <div class="rp-messages" id="rp-messages"></div>

    <div class="rp-input">
        <input type="text" class="rp-input-name" id="rp-agent-name" placeholder="<?php esc_attr_e('Your name', 'accelvia-connect-floating-cta'); ?>" />
        <input type="text" id="rp-text-input" placeholder="<?php esc_attr_e('Type your reply...', 'accelvia-connect-floating-cta'); ?>" />
        <button class="rp-send-btn" id="rp-send-btn">
            <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
    </div>

    <div class="rp-footer">
        <?php esc_html_e('Powered by', 'accelvia-connect-floating-cta'); ?> <a href="https://www.accelviateams.com" target="_blank" rel="noopener noreferrer">Accelvia Connect</a>
    </div>

    <script>
    (function() {
        var token = '<?php echo esc_js($accelvia_rp_token); ?>';
        var nonce = '<?php echo esc_js($accelvia_rp_nonce); ?>';
        var ajaxUrl = '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';
        var msgArea = document.getElementById('rp-messages');
        var textInput = document.getElementById('rp-text-input');
        var sendBtn = document.getElementById('rp-send-btn');
        var nameInput = document.getElementById('rp-agent-name');
        var lastId = 0;

        loadConversation();
        setInterval(loadConversation, 5000);

        sendBtn.addEventListener('click', sendReply);
        textInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') sendReply();
        });

        function loadConversation() {
            var fd = new FormData();
            fd.append('action', 'accelvia_support_magic_load');
            fd.append('nonce', nonce);
            fd.append('token', token);

            fetch(ajaxUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    if (!res.success) return;
                    var s = res.data.session;
                    document.getElementById('rp-visitor-info').textContent = s.visitor_name + (s.visitor_email ? ' (' + s.visitor_email + ')' : '');
                    document.getElementById('rp-status').textContent = s.status;

                    res.data.messages.forEach(function(m) {
                        if (parseInt(m.id) > lastId) {
                            lastId = parseInt(m.id);
                            appendMsg(m);
                        }
                    });
                });
        }

        function sendReply() {
            var text = textInput.value.trim();
            if (!text) return;
            var name = nameInput.value.trim() || 'Agent';

            var fd = new FormData();
            fd.append('action', 'accelvia_support_magic_reply');
            fd.append('nonce', nonce);
            fd.append('token', token);
            fd.append('content', text);
            fd.append('agent_name', name);
            fd.append('msg_type', 'text');

            textInput.value = '';
            fetch(ajaxUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function() { loadConversation(); });
        }

        function appendMsg(m) {
            var div = document.createElement('div');
            div.className = 'rp-msg rp-msg-' + m.sender_type;
            var html = '';
            if (m.sender_type !== 'visitor') {
                html += '<div class="rp-msg-sender">' + esc(m.agent_name || 'Agent') + '</div>';
            } else {
                html += '<div class="rp-msg-sender">' + esc(m.sender_type) + '</div>';
            }
            if (m.message_type === 'image' && m.media_url) {
                html += '<img src="' + esc(m.media_url) + '" />';
            } else if (m.message_type === 'voice' && m.media_url) {
                html += '<audio controls src="' + esc(m.media_url) + '"></audio>';
            } else {
                html += '<div>' + esc(m.content) + '</div>';
            }
            var d = new Date(m.created_at);
            html += '<div class="rp-msg-time">' + d.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) + '</div>';
            div.innerHTML = html;
            msgArea.appendChild(div);
            msgArea.scrollTop = msgArea.scrollHeight;
        }

        function esc(s) {
            if (!s) return '';
            var d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML;
        }
    })();
    </script>
</body>
</html>
