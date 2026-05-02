<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles Path A (Telegram/Slack/Discord), Path B (Magic Link Email), and AI responses.
 */
class Accelvia_Connect_Support_Notifier
{
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Broadcast notification to all active agents.
     */
    public function notify_all_agents($session_id, $message_text)
    {
        $agents  = $this->data->get_active_agents();
        $session = $this->data->get_session($session_id);
        if (!$session) {
            return;
        }

        $site_name = get_bloginfo('name');
        $subject   = sprintf(
            /* translators: %s: site name */
            __('[%s] New Support Message', 'accelvia-connect-floating-cta'),
            $site_name
        );

        $magic_url = add_query_arg(array(
            'accelvia_support' => 'reply',
            'token'            => $session->magic_token,
        ), home_url('/'));

        // Notify admin email always
        $admin_email = get_option('admin_email');
        $this->send_email($admin_email, $subject, $session, $message_text, $magic_url);

        // Notify each agent
        foreach ($agents as $agent) {
            if (!empty($agent->email) && $agent->email !== $admin_email) {
                $this->send_email($agent->email, $subject, $session, $message_text, $magic_url);
            }

            // Path A
            if (!empty($agent->path_a_type) && !empty($agent->path_a_config)) {
                $this->send_path_a($agent, $session, $message_text, $magic_url);
            }
        }
    }

    /**
     * Send Path B email with magic link.
     */
    private function send_email($to, $subject, $session, $message, $magic_url)
    {
        $body  = sprintf(__('From: %1$s (%2$s)', 'accelvia-connect-floating-cta'), $session->visitor_name, $session->visitor_email) . "\n\n";
        $body .= __('Message:', 'accelvia-connect-floating-cta') . "\n" . $message . "\n\n";
        $body .= __('Reply now (no login required):', 'accelvia-connect-floating-cta') . "\n" . $magic_url;

        wp_mail($to, $subject, $body);
    }

    /**
     * Dispatch Path A notification based on agent config.
     */
    private function send_path_a($agent, $session, $message, $magic_url)
    {
        $config = $agent->path_a_config;
        $text   = sprintf("📩 *%s* (%s):\n%s\n\n🔗 Reply: %s", $session->visitor_name, $session->visitor_email, $message, $magic_url);

        switch ($agent->path_a_type) {
            case 'telegram':
                $this->send_telegram($config, $text);
                break;
            case 'slack':
                $this->send_slack($config, $text);
                break;
            case 'discord':
                $this->send_discord($config, $text);
                break;
        }
    }

    private function send_telegram($config, $text)
    {
        // Config format: "bot_token|chat_id"
        $parts = explode('|', $config);
        if (count($parts) < 2) {
            return;
        }
        $url = 'https://api.telegram.org/bot' . $parts[0] . '/sendMessage';
        wp_remote_post($url, array(
            'body' => array(
                'chat_id'    => $parts[1],
                'text'       => $text,
                'parse_mode' => 'Markdown',
            ),
            'sslverify' => false,
        ));
    }

    private function send_slack($webhook_url, $text)
    {
        wp_remote_post($webhook_url, array(
            'headers'   => array('Content-Type' => 'application/json'),
            'body'      => wp_json_encode(array('text' => $text)),
            'sslverify' => false,
        ));
    }

    private function send_discord($webhook_url, $text)
    {
        wp_remote_post($webhook_url, array(
            'headers'   => array('Content-Type' => 'application/json'),
            'body'      => wp_json_encode(array('content' => $text)),
            'sslverify' => false,
        ));
    }

    // ── AI Integration (Gemini) ──

    /**
     * Generate an AI draft reply for a session.
     */
    public function get_ai_draft($session_id)
    {
        $settings = get_option('accelvia_connect_support_settings', array());
        $api_key  = isset($settings['ai_api_key']) ? $settings['ai_api_key'] : '';

        if (empty($api_key)) {
            return new WP_Error('no_key', __('Gemini API key not configured.', 'accelvia-connect-floating-cta'));
        }

        $session  = $this->data->get_session($session_id);
        $messages = $this->data->get_messages($session_id);
        if (!$session || empty($messages)) {
            return new WP_Error('no_data', __('No conversation data found.', 'accelvia-connect-floating-cta'));
        }

        $kb    = isset($settings['ai_knowledge_base']) ? $settings['ai_knowledge_base'] : '';
        $style = isset($settings['ai_response_style']) ? $settings['ai_response_style'] : 'professional';
        $site  = get_bloginfo('name');

        $system_prompt  = "You are a helpful customer support agent for '{$site}'. ";
        $system_prompt .= "Respond in a {$style} tone. Keep replies concise and helpful. ";
        if (!empty($kb)) {
            $system_prompt .= "Use this knowledge base:\n{$kb}\n";
        }

        $contents = array();
        foreach ($messages as $msg) {
            $role = ($msg->sender_type === 'visitor') ? 'user' : 'model';
            $text_content = !empty($msg->content) ? $msg->content : '[' . strtoupper($msg->message_type) . ' MESSAGE]';
            $contents[] = array(
                'role'  => $role,
                'parts' => array(array('text' => $text_content)),
            );
        }

        $url  = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=' . $api_key;
        $body = array(
            'systemInstruction' => array('parts' => array(array('text' => $system_prompt))),
            'contents'           => $contents,
        );

        $response = wp_remote_post($url, array(
            'headers'   => array('Content-Type' => 'application/json'),
            'body'      => wp_json_encode($body),
            'timeout'   => 30,
            'sslverify' => false,
        ));

        if (is_wp_error($response)) {
            error_log('Gemini API WP_Error: ' . $response->get_error_message());
            return $response;
        }

        $response_body = wp_remote_retrieve_body($response);
        $data = json_decode($response_body, true);
        
        if (isset($data['error'])) {
            error_log('Gemini API Error Response: ' . print_r($data['error'], true));
        }

        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return $data['candidates'][0]['content']['parts'][0]['text'];
        }

        error_log('Gemini API unexpected response structure: ' . $response_body);
        return new WP_Error('ai_fail', __('AI could not generate a response.', 'accelvia-connect-floating-cta'));
    }

    /**
     * Auto-reply using AI if enabled.
     */
    public function maybe_auto_reply($session_id)
    {
        $settings = get_option('accelvia_connect_support_settings', array());
        $enabled  = isset($settings['ai_enabled']) && $settings['ai_enabled'] === '1';
        $auto     = isset($settings['ai_auto_reply']) && $settings['ai_auto_reply'] === '1';

        if (!$enabled || !$auto) {
            return false;
        }

        $draft = $this->get_ai_draft($session_id);
        if (is_wp_error($draft)) {
            return false;
        }

        $this->data->add_message($session_id, 'ai', null, __('AI Assistant', 'accelvia-connect-floating-cta'), 'text', $draft);
        return true;
    }
}
