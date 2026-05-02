/**
 * Accelvia Support Chat Bubble — Public JS
 */
(function () {
    'use strict';

    if (typeof accelviaSupportData === 'undefined') return;

    var cfg = accelviaSupportData;
    var sessionToken = localStorage.getItem('ac_support_token') || '';
    var sessionId = localStorage.getItem('ac_support_id') || '';
    var lastMsgId = 0;
    var pollTimer = null;
    var mediaRecorder = null;
    var audioChunks = [];
    var isRecording = false;

    // DOM refs
    var launcherWrap, launcherBtn, closeBtn, win, msgArea, textInput, prechatWrap, chatBody, recIndicator;
    var audioPreviewPanel, audioPlayer, audioDeleteBtn, audioSendBtn, currentAudioFile, recTimerInterval, recStartTime;

    document.addEventListener('DOMContentLoaded', init);

    function init() {
        launcherWrap = document.getElementById('ac-support-launcher-wrap');
        launcherBtn = document.getElementById('ac-support-launcher');
        closeBtn = document.getElementById('ac-support-close-floating');
        win = document.getElementById('ac-support-window');
        
        if (!launcherWrap || !win) return;

        msgArea = win.querySelector('.ac-support-messages');
        textInput = win.querySelector('.ac-support-text-input');
        prechatWrap = win.querySelector('.ac-support-prechat-wrap');
        chatBody = win.querySelector('.ac-support-chat-body');
        recIndicator = win.querySelector('.ac-recording-indicator');

        // Cursor tracking for neon glow (Launcher)
        launcherWrap.addEventListener('mousemove', function(e) {
            var rect = launcherWrap.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            launcherWrap.style.setProperty('--x', x + 'px');
            launcherWrap.style.setProperty('--y', y + 'px');
        });

        // Cursor tracking for neon glow (Open Window)
        win.addEventListener('mousemove', function(e) {
            var rect = win.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            win.style.setProperty('--x', x + 'px');
            win.style.setProperty('--y', y + 'px');
        });

        launcherWrap.addEventListener('click', toggleWindow);
        if (closeBtn) closeBtn.addEventListener('click', toggleWindow);
        win.querySelector('.ac-support-start-btn').addEventListener('click', startSession);
        win.querySelector('.ac-support-send').addEventListener('click', sendText);
        win.querySelector('.ac-support-img-btn').addEventListener('click', triggerImageUpload);
        win.querySelector('.ac-support-voice-btn').addEventListener('click', toggleVoice);

        audioPreviewPanel = win.querySelector('.ac-audio-preview-panel');
        audioPlayer = win.querySelector('.ac-audio-player');
        audioDeleteBtn = win.querySelector('.ac-audio-delete-btn');
        audioSendBtn = win.querySelector('.ac-audio-send-btn');
        
        if (audioDeleteBtn) audioDeleteBtn.addEventListener('click', discardAudio);
        if (audioSendBtn) audioSendBtn.addEventListener('click', sendAudio);

        textInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendText(); }
        });

        // Resume existing session
        if (sessionToken) {
            showChatView();
            pollMessages();
        }
    }

    function toggleWindow() {
        win.classList.toggle('ac-open');
        var isOpen = win.classList.contains('ac-open');
        
        if (isOpen) {
            launcherWrap.classList.add('ac-hidden');
            if (closeBtn) closeBtn.style.display = 'flex';
            if (sessionToken) pollMessages();
        } else {
            launcherWrap.classList.remove('ac-hidden');
            if (closeBtn) closeBtn.style.display = 'none';
        }
    }

    function showChatView() {
        if (prechatWrap) prechatWrap.style.display = 'none';
        if (chatBody) chatBody.style.display = 'flex';
        // Hide greeting when chat is active
        var greeting = win.querySelector('.ac-support-neon-header');
        if (greeting) greeting.style.display = 'none';
    }

    // ── Session ──

    function startSession() {
        var name = win.querySelector('.ac-support-name').value.trim();
        var email = win.querySelector('.ac-support-email').value.trim();
        if (!name) {
            alert(cfg.i18n ? (cfg.i18n.enterName || 'Please enter your name to start the chat.') : 'Please enter your name to start the chat.');
            return;
        }

        var fd = new FormData();
        fd.append('action', 'accelvia_support_start');
        fd.append('nonce', cfg.nonce);
        fd.append('name', name);
        fd.append('email', email);

        fetch(cfg.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) {
                    sessionToken = res.data.session_token;
                    sessionId = res.data.session_id;
                    localStorage.setItem('ac_support_token', sessionToken);
                    localStorage.setItem('ac_support_id', sessionId);
                    showChatView();
                    pollMessages();
                }
            });
    }

    // ── Send Text ──

    function sendText() {
        var text = textInput.value.trim();
        if (!text || !sessionToken) return;

        appendMsg('visitor', text, 'text', '');
        textInput.value = '';

        var fd = new FormData();
        fd.append('action', 'accelvia_support_send');
        fd.append('nonce', cfg.nonce);
        fd.append('session_token', sessionToken);
        fd.append('content', text);
        fd.append('msg_type', 'text');

        fetch(cfg.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) lastMsgId = Math.max(lastMsgId, res.data.message_id);
            });
    }

    // ── Image Upload ──

    function triggerImageUpload() {
        var input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = function () {
            if (!input.files[0]) return;
            uploadMedia(input.files[0], 'image');
        };
        input.click();
    }

    function uploadMedia(file, type) {
        var fd = new FormData();
        fd.append('action', 'accelvia_support_upload');
        fd.append('nonce', cfg.nonce);
        fd.append('media', file);

        fetch(cfg.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) {
                    sendMediaMessage(type, res.data.url);
                }
            });
    }

    function sendMediaMessage(type, url) {
        appendMsg('visitor', '', type, url);

        var fd = new FormData();
        fd.append('action', 'accelvia_support_send');
        fd.append('nonce', cfg.nonce);
        fd.append('session_token', sessionToken);
        fd.append('content', type === 'image' ? '[Image]' : '[Voice Message]');
        fd.append('msg_type', type);
        fd.append('media_url', url);

        fetch(cfg.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) lastMsgId = Math.max(lastMsgId, res.data.message_id);
            });
    }

    // ── Voice Recording ──

    function toggleVoice() {
        if (isRecording) {
            stopRecording();
        } else {
            startRecording();
        }
    }

    function startRecording() {
        if (!navigator.mediaDevices) return;
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(function (stream) {
                audioChunks = [];
                mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.ondataavailable = function (e) { audioChunks.push(e.data); };
                mediaRecorder.onstop = function () {
                    stream.getTracks().forEach(function (t) { t.stop(); });
                    clearInterval(recTimerInterval);
                    var ext = (typeof MediaRecorder !== 'undefined' && MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported('audio/webm')) ? 'webm' : 'mp4';
                    var mime = ext === 'webm' ? 'audio/webm' : 'audio/mp4';
                    var blob = new Blob(audioChunks, { type: mime });
                    currentAudioFile = new File([blob], 'voice_' + Date.now() + '.' + ext, { type: mime });
                    
                    // Show Preview UI
                    recIndicator.style.display = 'none';
                    win.querySelector('.ac-support-voice-btn').style.display = 'none';
                    audioPreviewPanel.style.display = 'flex';
                    audioPlayer.src = URL.createObjectURL(blob);
                    isRecording = false;
                };
                mediaRecorder.start();
                isRecording = true;
                
                // Update UI for recording state
                textInput.style.display = 'none';
                win.querySelector('.ac-support-img-btn').style.display = 'none';
                win.querySelector('.ac-support-send').style.display = 'none';
                recIndicator.style.display = 'flex';
                
                // Start Timer
                recStartTime = Date.now();
                var timerSpan = recIndicator.querySelector('.ac-recording-timer');
                timerSpan.textContent = '0:00';
                recTimerInterval = setInterval(function() {
                    var secs = Math.floor((Date.now() - recStartTime) / 1000);
                    var m = Math.floor(secs / 60);
                    var s = secs % 60;
                    timerSpan.textContent = m + ':' + (s < 10 ? '0' : '') + s;
                }, 1000);
            })
            .catch(function () { /* permission denied */ });
    }

    function stopRecording() {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
    }

    function discardAudio() {
        currentAudioFile = null;
        audioPlayer.src = '';
        audioPreviewPanel.style.display = 'none';
        
        textInput.style.display = '';
        win.querySelector('.ac-support-img-btn').style.display = '';
        win.querySelector('.ac-support-voice-btn').style.display = '';
        win.querySelector('.ac-support-send').style.display = '';
    }

    function sendAudio() {
        if (currentAudioFile) {
            uploadMedia(currentAudioFile, 'voice');
            discardAudio();
        }
    }

    // ── Polling ──

    function pollMessages() {
        clearInterval(pollTimer);
        fetchMessages();
        pollTimer = setInterval(fetchMessages, 5000);
    }

    function fetchMessages() {
        if (!sessionToken) return;

        var fd = new FormData();
        fd.append('action', 'accelvia_support_poll');
        fd.append('nonce', cfg.nonce);
        fd.append('session_token', sessionToken);
        fd.append('since_id', lastMsgId);

        fetch(cfg.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success && res.data.messages.length) {
                    res.data.messages.forEach(function (m) {
                        if (parseInt(m.id) > lastMsgId) {
                            lastMsgId = parseInt(m.id);
                            if (m.sender_type !== 'visitor') {
                                appendMsg(m.sender_type, m.content, m.message_type, m.media_url, m.agent_name, m.created_at);
                            }
                        }
                    });
                }
            });
    }

    // ── Render Message ──

    function appendMsg(sender, content, type, mediaUrl, agentName, time) {
        var div = document.createElement('div');
        div.className = 'ac-msg ac-msg-' + sender;

        if (sender === 'visitor') {
            div.style.backgroundColor = cfg.color;
        }

        var html = '';
        if (sender !== 'visitor') {
            html += '<div class="ac-msg-sender">' + escHtml(agentName || (sender === 'ai' ? 'AI Assistant' : 'Agent')) + '</div>';
        }

        if (type === 'image' && mediaUrl) {
            html += '<img src="' + escHtml(mediaUrl) + '" alt="Image" />';
        } else if (type === 'voice' && mediaUrl) {
            html += '<audio controls src="' + escHtml(mediaUrl) + '"></audio>';
        } else {
            html += '<div>' + escHtml(content) + '</div>';
        }

        if (time) {
            var d = new Date(time);
            html += '<div class="ac-msg-time">' + d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) + '</div>';
        }

        div.innerHTML = html;
        msgArea.appendChild(div);
        msgArea.scrollTop = msgArea.scrollHeight;
    }

    function escHtml(s) {
        if (!s) return '';
        var d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }
})();
