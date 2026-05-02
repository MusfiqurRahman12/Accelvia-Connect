<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Core data operations for the support system.
 */
class Accelvia_Connect_Support_Data
{
    private $sessions_table;
    private $messages_table;
    private $agents_table;

    public function __construct()
    {
        global $wpdb;
        $this->sessions_table = $wpdb->prefix . 'accelvia_support_sessions';
        $this->messages_table = $wpdb->prefix . 'accelvia_support_messages';
        $this->agents_table   = $wpdb->prefix . 'accelvia_support_agents';
    }

    // ── Sessions ──

    public function create_session($name, $email)
    {
        global $wpdb;
        $token = wp_generate_password(32, false);
        $magic = wp_generate_password(32, false);
        $now   = current_time('mysql');

        $wpdb->insert($this->sessions_table, array(
            'session_token' => $token,
            'magic_token'   => $magic,
            'visitor_name'  => sanitize_text_field($name),
            'visitor_email' => sanitize_email($email),
            'status'        => 'open',
            'created_at'    => $now,
            'updated_at'    => $now,
        ));

        return array(
            'id'            => $wpdb->insert_id,
            'session_token' => $token,
            'magic_token'   => $magic,
        );
    }

    public function get_session($id)
    {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->sessions_table} WHERE id = %d",
            $id
        ));
    }

    public function get_session_by_token($token)
    {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->sessions_table} WHERE session_token = %s",
            $token
        ));
    }

    public function get_session_by_magic($token)
    {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->sessions_table} WHERE magic_token = %s",
            $token
        ));
    }

    public function get_all_sessions($status = '')
    {
        global $wpdb;
        if (!empty($status)) {
            return $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$this->sessions_table} WHERE status = %s ORDER BY updated_at DESC",
                $status
            ));
        }
        return $wpdb->get_results(
            "SELECT * FROM {$this->sessions_table} ORDER BY updated_at DESC"
        );
    }

    public function update_session_status($id, $status)
    {
        global $wpdb;
        $wpdb->update($this->sessions_table, array(
            'status'     => sanitize_text_field($status),
            'updated_at' => current_time('mysql'),
        ), array('id' => $id));
    }

    public function assign_session($id, $agent_id)
    {
        global $wpdb;
        $wpdb->update($this->sessions_table, array(
            'assigned_agent_id' => absint($agent_id),
            'status'            => 'assigned',
            'updated_at'        => current_time('mysql'),
        ), array('id' => $id));
    }

    public function delete_session($id)
    {
        global $wpdb;
        $this->delete_session_media($id);
        $wpdb->delete($this->messages_table, array('session_id' => $id));
        $wpdb->delete($this->sessions_table, array('id' => $id));
    }

    // ── Messages ──

    public function add_message($session_id, $sender_type, $agent_id, $agent_name, $msg_type, $content, $media_url = '')
    {
        global $wpdb;
        $wpdb->insert($this->messages_table, array(
            'session_id'   => absint($session_id),
            'sender_type'  => sanitize_text_field($sender_type),
            'agent_id'     => $agent_id ? absint($agent_id) : null,
            'agent_name'   => sanitize_text_field($agent_name),
            'message_type' => sanitize_text_field($msg_type),
            'content'      => sanitize_textarea_field($content),
            'media_url'    => esc_url_raw($media_url),
            'created_at'   => current_time('mysql'),
        ));

        // Touch session updated_at
        $wpdb->update($this->sessions_table, array(
            'updated_at' => current_time('mysql'),
        ), array('id' => $session_id));

        return $wpdb->insert_id;
    }

    public function get_messages($session_id, $since_id = 0)
    {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->messages_table} WHERE session_id = %d AND id > %d ORDER BY created_at ASC",
            $session_id,
            $since_id
        ));
    }

    // ── Agents ──

    public function get_agents()
    {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->agents_table} ORDER BY id ASC");
    }

    public function get_active_agents()
    {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->agents_table} WHERE is_active = 1 ORDER BY id ASC");
    }

    public function get_agent($id)
    {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->agents_table} WHERE id = %d",
            $id
        ));
    }

    public function save_agent($data)
    {
        global $wpdb;
        $row = array(
            'name'        => sanitize_text_field($data['name']),
            'email'       => sanitize_email($data['email']),
            'role'        => isset($data['role']) ? sanitize_text_field($data['role']) : 'agent',
            'path_a_type' => isset($data['path_a_type']) ? sanitize_text_field($data['path_a_type']) : '',
            'path_a_config' => isset($data['path_a_config']) ? sanitize_text_field($data['path_a_config']) : '',
            'is_active'   => isset($data['is_active']) ? absint($data['is_active']) : 1,
        );

        if (!empty($data['id'])) {
            $wpdb->update($this->agents_table, $row, array('id' => absint($data['id'])));
            return absint($data['id']);
        }

        $row['created_at'] = current_time('mysql');
        $wpdb->insert($this->agents_table, $row);
        return $wpdb->insert_id;
    }

    public function delete_agent($id)
    {
        global $wpdb;
        $wpdb->delete($this->agents_table, array('id' => absint($id)));
    }

    // ── Cleanup ──

    public function cleanup_old_data()
    {
        global $wpdb;
        $settings  = get_option('accelvia_connect_support_settings', array());
        $days      = isset($settings['retention_days']) ? absint($settings['retention_days']) : 3;
        $threshold = gmdate('Y-m-d H:i:s', strtotime("-{$days} days"));

        $old_sessions = $wpdb->get_results($wpdb->prepare(
            "SELECT id FROM {$this->sessions_table} WHERE created_at < %s",
            $threshold
        ));

        foreach ($old_sessions as $session) {
            $this->delete_session($session->id);
        }
    }

    // ── Media Helpers ──

    public function get_upload_dir()
    {
        $upload = wp_upload_dir();
        $dir    = $upload['basedir'] . '/accelvia-support';
        if (!file_exists($dir)) {
            wp_mkdir_p($dir);
        }
        return $dir;
    }

    public function get_upload_url()
    {
        $upload = wp_upload_dir();
        return $upload['baseurl'] . '/accelvia-support';
    }

    private function delete_session_media($session_id)
    {
        global $wpdb;
        $media_msgs = $wpdb->get_results($wpdb->prepare(
            "SELECT media_url FROM {$this->messages_table} WHERE session_id = %d AND media_url != ''",
            $session_id
        ));

        $upload_dir = $this->get_upload_dir();
        foreach ($media_msgs as $msg) {
            $filename = basename($msg->media_url);
            $filepath = $upload_dir . '/' . $filename;
            if (file_exists($filepath)) {
                wp_delete_file($filepath);
            }
        }
    }
}
