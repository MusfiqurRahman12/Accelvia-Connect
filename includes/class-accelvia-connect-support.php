<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main support controller — registers hooks and handles all AJAX endpoints.
 */
class Accelvia_Connect_Support
{
    private $data;
    private $notifier;

    public function __construct()
    {
        require_once ACCELVIA_CONNECT_PLUGIN_DIR . 'includes/class-accelvia-connect-support-data.php';
        require_once ACCELVIA_CONNECT_PLUGIN_DIR . 'includes/class-accelvia-connect-support-notifier.php';

        $this->data     = new Accelvia_Connect_Support_Data();
        $this->notifier = new Accelvia_Connect_Support_Notifier($this->data);
    }

    public function get_data()
    {
        return $this->data;
    }

    /**
     * Register all AJAX hooks and cron.
     */
    public function register_hooks()
    {
        // Visitor AJAX (nopriv)
        add_action('wp_ajax_nopriv_accelvia_support_start', array($this, 'ajax_start_session'));
        add_action('wp_ajax_accelvia_support_start', array($this, 'ajax_start_session'));

        add_action('wp_ajax_nopriv_accelvia_support_send', array($this, 'ajax_visitor_send'));
        add_action('wp_ajax_accelvia_support_send', array($this, 'ajax_visitor_send'));

        add_action('wp_ajax_nopriv_accelvia_support_poll', array($this, 'ajax_visitor_poll'));
        add_action('wp_ajax_accelvia_support_poll', array($this, 'ajax_visitor_poll'));

        add_action('wp_ajax_nopriv_accelvia_support_upload', array($this, 'ajax_upload_media'));
        add_action('wp_ajax_accelvia_support_upload', array($this, 'ajax_upload_media'));

        // Admin AJAX
        add_action('wp_ajax_accelvia_support_sessions', array($this, 'ajax_admin_sessions'));
        add_action('wp_ajax_accelvia_support_messages', array($this, 'ajax_admin_messages'));
        add_action('wp_ajax_accelvia_support_reply', array($this, 'ajax_admin_reply'));
        add_action('wp_ajax_accelvia_support_assign', array($this, 'ajax_admin_assign'));
        add_action('wp_ajax_accelvia_support_close', array($this, 'ajax_admin_close'));
        add_action('wp_ajax_accelvia_support_delete', array($this, 'ajax_admin_delete'));
        add_action('wp_ajax_accelvia_support_ai_draft', array($this, 'ajax_admin_ai_draft'));

        // Agent AJAX
        add_action('wp_ajax_accelvia_support_save_agent', array($this, 'ajax_save_agent'));
        add_action('wp_ajax_accelvia_support_get_agents', array($this, 'ajax_get_agents'));
        add_action('wp_ajax_accelvia_support_delete_agent', array($this, 'ajax_delete_agent'));

        // Settings AJAX
        add_action('wp_ajax_accelvia_support_save_settings', array($this, 'ajax_save_settings'));
        add_action('wp_ajax_accelvia_support_get_settings', array($this, 'ajax_get_settings'));

        // Magic Link AJAX (nopriv for external agents)
        add_action('wp_ajax_nopriv_accelvia_support_magic_load', array($this, 'ajax_magic_load'));
        add_action('wp_ajax_accelvia_support_magic_load', array($this, 'ajax_magic_load'));
        add_action('wp_ajax_nopriv_accelvia_support_magic_reply', array($this, 'ajax_magic_reply'));
        add_action('wp_ajax_accelvia_support_magic_reply', array($this, 'ajax_magic_reply'));

        // Template redirect for Path B page
        add_action('template_redirect', array($this, 'handle_magic_redirect'));

        // Cron cleanup
        add_action('accelvia_support_daily_cleanup', array($this->data, 'cleanup_old_data'));
    }

    // ── Path B Template Redirect ──

    public function handle_magic_redirect()
    {
        if (!isset($_GET['accelvia_support']) || $_GET['accelvia_support'] !== 'reply') {
            return;
        }
        $token = isset($_GET['token']) ? sanitize_text_field(wp_unslash($_GET['token'])) : '';
        if (empty($token)) {
            wp_die(esc_html__('Invalid support link.', 'accelvia-connect-floating-cta'));
        }
        $session = $this->data->get_session_by_magic($token);
        if (!$session) {
            wp_die(esc_html__('This support session has expired or does not exist.', 'accelvia-connect-floating-cta'));
        }
        include ACCELVIA_CONNECT_PLUGIN_DIR . 'public/views/response-page.php';
        exit;
    }

    // ── Visitor AJAX ──

    public function ajax_start_session()
    {
        check_ajax_referer('accelvia_support_nonce', 'nonce');
        $name  = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

        if (empty($name)) {
            wp_send_json_error(array('message' => __('Name is required.', 'accelvia-connect-floating-cta')));
        }

        $result = $this->data->create_session($name, $email);
        wp_send_json_success(array('session_token' => $result['session_token'], 'session_id' => $result['id']));
    }

    public function ajax_visitor_send()
    {
        check_ajax_referer('accelvia_support_nonce', 'nonce');
        $token    = isset($_POST['session_token']) ? sanitize_text_field(wp_unslash($_POST['session_token'])) : '';
        $content  = isset($_POST['content']) ? sanitize_textarea_field(wp_unslash($_POST['content'])) : '';
        $msg_type = isset($_POST['msg_type']) ? sanitize_text_field(wp_unslash($_POST['msg_type'])) : 'text';
        $media    = isset($_POST['media_url']) ? esc_url_raw(wp_unslash($_POST['media_url'])) : '';

        $session = $this->data->get_session_by_token($token);
        if (!$session) {
            wp_send_json_error(array('message' => __('Invalid session.', 'accelvia-connect-floating-cta')));
        }

        $msg_id = $this->data->add_message($session->id, 'visitor', null, '', $msg_type, $content, $media);

        // Notify agents
        $notify_text = ($msg_type === 'text') ? $content : '[' . $msg_type . ']';
        $this->notifier->notify_all_agents($session->id, $notify_text);

        // Try AI auto-reply
        $this->notifier->maybe_auto_reply($session->id);

        wp_send_json_success(array('message_id' => $msg_id));
    }

    public function ajax_visitor_poll()
    {
        check_ajax_referer('accelvia_support_nonce', 'nonce');
        $token    = isset($_POST['session_token']) ? sanitize_text_field(wp_unslash($_POST['session_token'])) : '';
        $since_id = isset($_POST['since_id']) ? absint($_POST['since_id']) : 0;

        $session = $this->data->get_session_by_token($token);
        if (!$session) {
            wp_send_json_error(array('message' => __('Invalid session.', 'accelvia-connect-floating-cta')));
        }

        $messages = $this->data->get_messages($session->id, $since_id);
        wp_send_json_success(array('messages' => $messages));
    }

    public function ajax_upload_media()
    {
        check_ajax_referer('accelvia_support_nonce', 'nonce');

        if (empty($_FILES['media'])) {
            wp_send_json_error(array('message' => __('No file uploaded.', 'accelvia-connect-floating-cta')));
        }

        $file      = $_FILES['media'];
        $allowed   = array('image/jpeg', 'image/png', 'image/webp', 'image/gif', 'audio/webm', 'audio/mpeg', 'audio/ogg', 'audio/mp4');
        $file_type = wp_check_filetype($file['name']);

        if (!in_array($file['type'], $allowed, true)) {
            wp_send_json_error(array('message' => __('File type not allowed.', 'accelvia-connect-floating-cta')));
        }

        $upload_dir = $this->data->get_upload_dir();
        $filename   = wp_unique_filename($upload_dir, sanitize_file_name($file['name']));
        $filepath   = $upload_dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            wp_send_json_error(array('message' => __('Upload failed.', 'accelvia-connect-floating-cta')));
        }

        $url = $this->data->get_upload_url() . '/' . $filename;
        wp_send_json_success(array('url' => $url));
    }

    // ── Admin AJAX ──

    public function ajax_admin_sessions()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }

        $status   = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : '';
        $sessions = $this->data->get_all_sessions($status);

        // Enrich with last message preview and agent name
        foreach ($sessions as &$s) {
            $msgs = $this->data->get_messages($s->id);
            $last = !empty($msgs) ? end($msgs) : null;
            $s->last_message = $last ? wp_trim_words($last->content, 12) : '';
            $s->message_count = count($msgs);

            if ($s->assigned_agent_id) {
                $agent = $this->data->get_agent($s->assigned_agent_id);
                $s->assigned_agent_name = $agent ? $agent->name : '';
            } else {
                $s->assigned_agent_name = '';
            }
        }

        wp_send_json_success(array('sessions' => $sessions));
    }

    public function ajax_admin_messages()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }

        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $since_id   = isset($_POST['since_id']) ? absint($_POST['since_id']) : 0;
        $messages   = $this->data->get_messages($session_id, $since_id);

        wp_send_json_success(array('messages' => $messages));
    }

    public function ajax_admin_reply()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }

        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $content    = isset($_POST['content']) ? sanitize_textarea_field(wp_unslash($_POST['content'])) : '';
        $msg_type   = isset($_POST['msg_type']) ? sanitize_text_field(wp_unslash($_POST['msg_type'])) : 'text';
        $media      = isset($_POST['media_url']) ? esc_url_raw(wp_unslash($_POST['media_url'])) : '';

        $current_user = wp_get_current_user();
        $agent_name   = $current_user->display_name;

        $msg_id = $this->data->add_message($session_id, 'agent', $current_user->ID, $agent_name, $msg_type, $content, $media);

        // Auto-assign if not assigned
        $session = $this->data->get_session($session_id);
        if ($session && empty($session->assigned_agent_id)) {
            $this->data->assign_session($session_id, $current_user->ID);
        }

        wp_send_json_success(array('message_id' => $msg_id));
    }

    public function ajax_admin_assign()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $agent_id   = isset($_POST['agent_id']) ? absint($_POST['agent_id']) : 0;
        $this->data->assign_session($session_id, $agent_id);
        wp_send_json_success();
    }

    public function ajax_admin_close()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $this->data->update_session_status($session_id, 'closed');
        wp_send_json_success();
    }

    public function ajax_admin_delete()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $this->data->delete_session($session_id);
        wp_send_json_success();
    }

    public function ajax_admin_ai_draft()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $session_id = isset($_POST['session_id']) ? absint($_POST['session_id']) : 0;
        $draft = $this->notifier->get_ai_draft($session_id);
        if (is_wp_error($draft)) {
            wp_send_json_error(array('message' => $draft->get_error_message()));
        }
        wp_send_json_success(array('draft' => $draft));
    }

    // ── Agent Management AJAX ──

    public function ajax_get_agents()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        wp_send_json_success(array('agents' => $this->data->get_agents()));
    }

    public function ajax_save_agent()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $agent_data = array(
            'id'           => isset($_POST['agent_id']) ? absint($_POST['agent_id']) : 0,
            'name'         => isset($_POST['agent_name']) ? sanitize_text_field(wp_unslash($_POST['agent_name'])) : '',
            'email'        => isset($_POST['agent_email']) ? sanitize_email(wp_unslash($_POST['agent_email'])) : '',
            'role'         => isset($_POST['agent_role']) ? sanitize_text_field(wp_unslash($_POST['agent_role'])) : 'agent',
            'path_a_type'  => isset($_POST['path_a_type']) ? sanitize_text_field(wp_unslash($_POST['path_a_type'])) : '',
            'path_a_config' => isset($_POST['path_a_config']) ? sanitize_text_field(wp_unslash($_POST['path_a_config'])) : '',
            'is_active'    => isset($_POST['is_active']) ? absint($_POST['is_active']) : 1,
        );

        if (empty($agent_data['name']) || empty($agent_data['email'])) {
            wp_send_json_error(array('message' => __('Name and email are required.', 'accelvia-connect-floating-cta')));
        }

        $id = $this->data->save_agent($agent_data);
        wp_send_json_success(array('agent_id' => $id));
    }

    public function ajax_delete_agent()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }
        $id = isset($_POST['agent_id']) ? absint($_POST['agent_id']) : 0;
        $this->data->delete_agent($id);
        wp_send_json_success();
    }

    // ── Settings AJAX ──

    public function ajax_save_settings()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }

        $settings = array(
            'enabled'           => isset($_POST['enabled']) ? '1' : '0',
            'retention_days'    => isset($_POST['retention_days']) ? absint($_POST['retention_days']) : 3,
            'chat_title'        => isset($_POST['chat_title']) ? sanitize_text_field(wp_unslash($_POST['chat_title'])) : 'Support',
            'chat_subtitle'     => isset($_POST['chat_subtitle']) ? sanitize_text_field(wp_unslash($_POST['chat_subtitle'])) : '',
            'chat_color'        => isset($_POST['chat_color']) ? sanitize_hex_color(wp_unslash($_POST['chat_color'])) : '#0073aa',
            'ai_enabled'        => isset($_POST['ai_enabled']) ? '1' : '0',
            'ai_api_key'        => isset($_POST['ai_api_key']) ? sanitize_text_field(wp_unslash($_POST['ai_api_key'])) : '',
            'ai_knowledge_base' => isset($_POST['ai_knowledge_base']) ? sanitize_textarea_field(wp_unslash($_POST['ai_knowledge_base'])) : '',
            'ai_response_style' => isset($_POST['ai_response_style']) ? sanitize_text_field(wp_unslash($_POST['ai_response_style'])) : 'professional',
            'ai_auto_reply'     => isset($_POST['ai_auto_reply']) ? '1' : '0',
        );

        update_option('accelvia_connect_support_settings', $settings);
        wp_send_json_success();
    }

    public function ajax_get_settings()
    {
        check_ajax_referer('accelvia_support_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized.', 'accelvia-connect-floating-cta')));
        }

        $defaults = array(
            'enabled'           => '1',
            'retention_days'    => 3,
            'chat_title'        => __('Support', 'accelvia-connect-floating-cta'),
            'chat_subtitle'     => __('We typically reply in a few minutes', 'accelvia-connect-floating-cta'),
            'chat_color'        => '#0073aa',
            'ai_enabled'        => '0',
            'ai_api_key'        => '',
            'ai_knowledge_base' => '',
            'ai_response_style' => 'professional',
            'ai_auto_reply'     => '0',
        );
        $settings = wp_parse_args(get_option('accelvia_connect_support_settings', array()), $defaults);
        wp_send_json_success(array('settings' => $settings));
    }

    // ── Magic Link AJAX (Path B — no auth required) ──

    public function ajax_magic_load()
    {
        check_ajax_referer('accelvia_support_magic_nonce', 'nonce');
        $token = isset($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
        $session = $this->data->get_session_by_magic($token);
        if (!$session) {
            wp_send_json_error(array('message' => __('Invalid or expired link.', 'accelvia-connect-floating-cta')));
        }
        $messages = $this->data->get_messages($session->id);
        wp_send_json_success(array('session' => $session, 'messages' => $messages));
    }

    public function ajax_magic_reply()
    {
        check_ajax_referer('accelvia_support_magic_nonce', 'nonce');
        $token    = isset($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
        $content  = isset($_POST['content']) ? sanitize_textarea_field(wp_unslash($_POST['content'])) : '';
        $name     = isset($_POST['agent_name']) ? sanitize_text_field(wp_unslash($_POST['agent_name'])) : __('Agent', 'accelvia-connect-floating-cta');
        $msg_type = isset($_POST['msg_type']) ? sanitize_text_field(wp_unslash($_POST['msg_type'])) : 'text';
        $media    = isset($_POST['media_url']) ? esc_url_raw(wp_unslash($_POST['media_url'])) : '';

        $session = $this->data->get_session_by_magic($token);
        if (!$session) {
            wp_send_json_error(array('message' => __('Invalid session.', 'accelvia-connect-floating-cta')));
        }

        $msg_id = $this->data->add_message($session->id, 'agent', null, $name, $msg_type, $content, $media);
        wp_send_json_success(array('message_id' => $msg_id));
    }
}
