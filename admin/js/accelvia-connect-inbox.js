/**
 * Accelvia Support — Admin Inbox JS
 */
(function($) {
    'use strict';

    if (typeof accelviaSupportAdmin === 'undefined') return;

    var nonce = accelviaSupportAdmin.nonce;
    var ajaxUrl = accelviaSupportAdmin.ajaxUrl;
    var activeSessionId = null;
    var lastMsgId = 0;

    $(function() {
        if ($('#ac-inbox-wrap').length) {
            loadSessions();
            setInterval(function() { if (activeSessionId) loadMessages(activeSessionId); }, 5000);
        }
        if ($('#ac-agents-wrap').length) {
            loadAgents();
        }
        if ($('#ac-support-settings-wrap').length) {
            loadSettings();
        }

        // Inbox Events
        $(document).on('click', '.ac-inbox-item', function() {
            $('.ac-inbox-item').removeClass('active');
            $(this).addClass('active');
            activeSessionId = $(this).data('id');
            lastMsgId = 0;
            loadMessages(activeSessionId);
        });

        $(document).on('click', '#ac-inbox-send', function(e) { e.preventDefault(); sendAdminReply(); });
        $(document).on('keydown', '#ac-inbox-text', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendAdminReply(); }
        });

        $(document).on('click', '#ac-inbox-close-btn', function(e) { e.preventDefault(); updateSession('accelvia_support_close'); });
        $(document).on('click', '#ac-inbox-delete-btn', function(e) {
            e.preventDefault();
            if (confirm('Delete this conversation permanently?')) updateSession('accelvia_support_delete');
        });
        $(document).on('click', '#ac-inbox-ai-btn', function(e) { e.preventDefault(); getAiDraft(); });
        $(document).on('change', '#ac-inbox-filter', function() { loadSessions($(this).val()); });

        // Agent Events
        $(document).on('click', '#ac-add-agent', function() { addAgentRow(); });
        $(document).on('click', '.ac-save-agent', function() { saveAgent($(this).closest('tr')); });
        $(document).on('click', '.ac-delete-agent', function(e) {
            e.preventDefault();
            var row = $(this).closest('tr');
            var id = row.data('id') || row.attr('data-id');
            if (id) deleteAgent(id, row); else row.remove();
        });

        // Settings Events
        $(document).on('click', '#ac-save-support-settings', function(e) { e.preventDefault(); saveSettings(); });

        // Logo Upload Events
        var logoFrame;
        $(document).on('click', '#ac-ss-logo-upload', function(e) {
            e.preventDefault();
            if (logoFrame) { logoFrame.open(); return; }
            logoFrame = wp.media({ title: 'Select Logo', button: { text: 'Use this logo' }, multiple: false });
            logoFrame.on('select', function() {
                var attachment = logoFrame.state().get('selection').first().toJSON();
                $('#ac-ss-logo').val(attachment.url);
                $('#ac-ss-logo-preview').attr('src', attachment.url).show();
                $('#ac-ss-logo-remove').show();
            });
            logoFrame.open();
        });
        $(document).on('click', '#ac-ss-logo-remove', function(e) {
            e.preventDefault();
            $('#ac-ss-logo').val('');
            $('#ac-ss-logo-preview').attr('src', '').hide();
            $(this).hide();
        });
    });

    // Helper for standard jQuery AJAX POST
    function doPost(data, callback) {
        data.nonce = nonce;
        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: data,
            dataType: 'text',
            success: function(raw) {
                var res = { success: false, data: { message: 'Invalid response from server.' } };
                try {
                    var jsonStr = raw.substring(raw.indexOf('{'), raw.lastIndexOf('}') + 1);
                    if (jsonStr) {
                        res = JSON.parse(jsonStr);
                    }
                } catch(e) {
                    console.error('JSON Parse Error', e, raw);
                }
                callback(res);
            },
            error: function(xhr, status, error) {
                console.error('Accelvia AJAX Error:', status, error);
                alert('Request failed: ' + (error || 'Unknown error. Please reload and try again.'));
            }
        });
    }

    // ── Sessions ──
    function loadSessions(status) {
        var data = { action: 'accelvia_support_sessions' };
        if (status) data.status = status;

        doPost(data, function(res) {
            if (!res.success) return;
            var list = $('#ac-inbox-sessions');
            list.empty();
            if (!res.data.sessions.length) {
                list.html('<div style="padding:20px;text-align:center;color:#999;">No conversations yet.</div>');
                return;
            }
            res.data.sessions.forEach(function(s) {
                var statusCls = 'ac-inbox-status-' + s.status;
                list.append(
                    '<div class="ac-inbox-item' + (s.id == activeSessionId ? ' active' : '') + '" data-id="' + s.id + '">' +
                    '<div class="ac-inbox-item-name">' + esc(s.visitor_name) + '</div>' +
                    '<div class="ac-inbox-item-preview">' + esc(s.last_message) + '</div>' +
                    '<div class="ac-inbox-item-meta"><span class="ac-inbox-status ' + statusCls + '">' + s.status + '</span>' +
                    '<span>' + s.message_count + ' msgs</span></div></div>'
                );
            });
        });
    }

    // ── Messages ──
    function loadMessages(sessionId) {
        doPost({
            action: 'accelvia_support_messages',
            session_id: sessionId,
            since_id: lastMsgId
        }, function(res) {
            if (!res.success) return;
            var area = $('#ac-inbox-messages');
            if (lastMsgId === 0) area.empty();

            res.data.messages.forEach(function(m) {
                if (parseInt(m.id) > lastMsgId) {
                    lastMsgId = parseInt(m.id);
                    var cls = 'ac-inbox-msg ac-inbox-msg-' + m.sender_type;
                    var html = '<div class="ac-inbox-msg-sender">' + esc(m.agent_name || m.sender_type) + '</div>';
                    if (m.message_type === 'image' && m.media_url) html += '<img src="' + esc(m.media_url) + '" />';
                    else if (m.message_type === 'voice' && m.media_url) html += '<audio controls src="' + esc(m.media_url) + '"></audio>';
                    else html += '<div>' + esc(m.content) + '</div>';
                    html += '<div class="ac-inbox-msg-time">' + m.created_at + '</div>';
                    area.append('<div class="' + cls + '">' + html + '</div>');
                }
            });

            area[0].scrollTop = area[0].scrollHeight;
            $('.ac-inbox-reply, .ac-inbox-conv-actions, .ac-inbox-conv-header').show();
        });
    }

    // ── Reply ──
    function sendAdminReply() {
        var text = $('#ac-inbox-text').val().trim();
        if (!text || !activeSessionId) return;

        $('#ac-inbox-text').val('');
        doPost({
            action: 'accelvia_support_reply',
            session_id: activeSessionId,
            content: text,
            msg_type: 'text'
        }, function() {
            loadMessages(activeSessionId);
        });
    }

    // ── Actions ──
    function updateSession(action) {
        if (!activeSessionId) return;
        doPost({
            action: action,
            session_id: activeSessionId
        }, function(res) {
            if (res && res.success) {
                activeSessionId = null;
                lastMsgId = 0;
                $('#ac-inbox-messages').empty();
                $('.ac-inbox-reply, .ac-inbox-conv-actions, .ac-inbox-conv-header').hide();
                loadSessions($('#ac-inbox-filter').val());
            } else {
                alert('Action failed: ' + (res.data && res.data.message ? res.data.message : 'Unknown error'));
            }
        });
    }

    // ── AI Draft ──
    function getAiDraft() {
        if (!activeSessionId) return;
        var btn = $('#ac-inbox-ai-btn');
        btn.prop('disabled', true).text('Thinking...');

        doPost({
            action: 'accelvia_support_ai_draft',
            session_id: activeSessionId
        }, function(res) {
            btn.prop('disabled', false).text('✨ AI Draft');
            if (res.success) {
                $('#ac-inbox-text').val(res.data.draft);
            } else {
                alert(res.data && res.data.message ? res.data.message : 'AI error');
            }
        });
    }

    // ── Agents ──
    function loadAgents() {
        doPost({ action: 'accelvia_support_get_agents' }, function(res) {
            if (!res.success) return;
            var tbody = $('#ac-agents-tbody');
            tbody.empty();
            res.data.agents.forEach(function(a) {
                appendAgentRow(a);
            });
        });
    }

    function addAgentRow() {
        var row = appendAgentRow({ id: '', name: '', email: '', role: 'agent', path_a_type: '', path_a_config: '', is_active: 1 });
        // Highlight the new row briefly so the user notices it
        if (row) {
            row.css('background', '#fff8e1');
            setTimeout(function() { row.css('background', ''); }, 2000);
            row.find('.ag-name').focus();
        }
    }

    function appendAgentRow(a) {
        var html = '<tr data-id="' + (a.id || '') + '">' +
            '<td><input type="text" class="ag-name" value="' + esc(a.name) + '" placeholder="Name" /></td>' +
            '<td><input type="email" class="ag-email" value="' + esc(a.email) + '" placeholder="Email" /></td>' +
            '<td><select class="ag-role"><option value="agent"' + (a.role === 'agent' ? ' selected' : '') + '>Agent</option><option value="admin"' + (a.role === 'admin' ? ' selected' : '') + '>Admin</option></select></td>' +
            '<td><select class="ag-pa-type"><option value="">None</option><option value="telegram"' + (a.path_a_type === 'telegram' ? ' selected' : '') + '>Telegram</option><option value="slack"' + (a.path_a_type === 'slack' ? ' selected' : '') + '>Slack</option><option value="discord"' + (a.path_a_type === 'discord' ? ' selected' : '') + '>Discord</option></select></td>' +
            '<td><input type="text" class="ag-pa-config" value="' + esc(a.path_a_config) + '" placeholder="Webhook / bot_token|chat_id" /></td>' +
            '<td><button type="button" class="button ac-save-agent">Save</button> <button type="button" class="button ac-delete-agent" style="color:#d63638;">×</button></td></tr>';
        var $row = $(html);
        $('#ac-agents-tbody').append($row);
        return $row;
    }

    function saveAgent(row) {
        var name = row.find('.ag-name').val().trim();
        var email = row.find('.ag-email').val().trim();

        if (!name || !email) {
            alert('Name and Email are required to save an agent.');
            if (!name) row.find('.ag-name').focus();
            else row.find('.ag-email').focus();
            return;
        }

        var btn = row.find('.ac-save-agent');
        btn.prop('disabled', true).text('Saving...');

        doPost({
            action: 'accelvia_support_save_agent',
            agent_id: row.data('id') || '',
            agent_name: name,
            agent_email: email,
            agent_role: row.find('.ag-role').val(),
            path_a_type: row.find('.ag-pa-type').val(),
            path_a_config: row.find('.ag-pa-config').val(),
            is_active: 1
        }, function(res) {
            btn.prop('disabled', false);
            if (res.success) {
                row.data('id', res.data.agent_id);
                row.attr('data-id', res.data.agent_id);
                btn.text('✓ Saved').delay(1500).queue(function(n){ $(this).text('Save'); n(); });
                row.css('background', '#e8f5e9');
                setTimeout(function() { row.css('background', ''); }, 1500);
            } else {
                var msg = (res.data && res.data.message) ? res.data.message : 'Save failed. Please try again.';
                alert(msg);
                btn.text('Save');
            }
        });
    }

    function deleteAgent(id, row) {
        if (!confirm('Remove this agent?')) return;
        
        var btn = row.find('.ac-delete-agent');
        var originalText = btn.text();
        btn.prop('disabled', true).text('...');
        
        doPost({
            action: 'accelvia_support_delete_agent',
            agent_id: id
        }, function(res) { 
            if (res && res.success) {
                row.fadeOut(300, function() { $(this).remove(); });
            } else {
                btn.prop('disabled', false).text(originalText);
                alert('Failed to delete agent: ' + (res.data && res.data.message ? res.data.message : 'Unknown error'));
            }
        });
    }

    // ── Settings ──
    function loadSettings() {
        doPost({ action: 'accelvia_support_get_settings' }, function(res) {
            if (!res.success) return;
            var s = res.data.settings;
            $('#ac-ss-enabled').prop('checked', s.enabled === '1');
            $('#ac-ss-retention').val(s.retention_days);
            $('#ac-ss-title').val(s.chat_title);
            $('#ac-ss-subtitle').val(s.chat_subtitle);
            $('#ac-ss-color').val(s.chat_color || '#ff5e62');
            $('#ac-ss-color-2').val(s.chat_color_2 || '#ff9966');
            if (s.chat_logo) {
                $('#ac-ss-logo').val(s.chat_logo);
                $('#ac-ss-logo-preview').attr('src', s.chat_logo).show();
                $('#ac-ss-logo-remove').show();
            } else {
                $('#ac-ss-logo').val('');
                $('#ac-ss-logo-preview').attr('src', '').hide();
                $('#ac-ss-logo-remove').hide();
            }
            $('#ac-ss-ai-enabled').prop('checked', s.ai_enabled === '1');
            $('#ac-ss-ai-key').val(s.ai_api_key);
            $('#ac-ss-ai-kb').val(s.ai_knowledge_base);
            $('#ac-ss-ai-style').val(s.ai_response_style);
            $('#ac-ss-ai-auto').prop('checked', s.ai_auto_reply === '1');
        });
    }

    function saveSettings() {
        doPost({
            action: 'accelvia_support_save_settings',
            enabled: $('#ac-ss-enabled').is(':checked') ? '1' : '',
            retention_days: $('#ac-ss-retention').val(),
            chat_title: $('#ac-ss-title').val(),
            chat_subtitle: $('#ac-ss-subtitle').val(),
            chat_color: $('#ac-ss-color').val(),
            chat_color_2: $('#ac-ss-color-2').val(),
            chat_logo: $('#ac-ss-logo').val(),
            ai_enabled: $('#ac-ss-ai-enabled').is(':checked') ? '1' : '',
            ai_api_key: $('#ac-ss-ai-key').val(),
            ai_knowledge_base: $('#ac-ss-ai-kb').val(),
            ai_response_style: $('#ac-ss-ai-style').val(),
            ai_auto_reply: $('#ac-ss-ai-auto').is(':checked') ? '1' : ''
        }, function(res) {
            if (res.success) {
                $('#ac-save-support-settings').text('✓ Saved!').delay(1500).queue(function(n){ $(this).text('Save Settings'); n(); });
            } else {
                alert('Save failed. Please try again.');
            }
        });
    }

    function esc(s) {
        if (!s) return '';
        return $('<div>').text(s).html();
    }

})(jQuery);
