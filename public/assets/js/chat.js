window.ChatUI = (() => {
    function appendMessage(msg) {
        const box = document.getElementById('mmChatMessages');
        if (!box) return;
        document.getElementById('mmChatEmptyHint')?.remove();
        const div = document.createElement('div');
        div.className = 'd-flex gap-2';
        const safeText = (msg.message_text || '').replace(/</g, '&lt;');
        const attach = msg.attachment_name ? `<div class="mt-1 text-info">📎 ${msg.attachment_name.replace(/</g, '&lt;')}</div>` : '';
        div.innerHTML = `
            <span class="mm-avatar mm-avatar-sm" style="background:${msg.sender_color};">${msg.sender_initials}</span>
            <div>
                <div style="font-size:12px;"><strong class="text-white">${msg.sender_name}</strong> <span class="text-secondary">${msg.time}</span></div>
                <div class="p-2 rounded-3 mt-1" style="background:#1E293B;font-size:13px;">${safeText}${attach}</div>
            </div>
        `;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function appendEmoji(emoji) {
        const input = document.getElementById('mmChatInput');
        if (input) {
            input.value += emoji;
            input.focus();
        }
    }

    async function sendToServer(message, attachment = '') {
        const room = document.getElementById('mmLiveRoom');
        const meetingId = Number(room?.dataset.meetingDbId || 0);
        const endpoint = room?.dataset.chatEndpoint || `${window.MM_BASE || ''}/meeting-room/chat`;
        const senderName = room?.dataset.userName || 'Guest';
        if (!meetingId) return;
        const res = await MeetMind.api(endpoint, {
            meeting_id: meetingId,
            sender_name: senderName,
            message,
            attachment,
        });
        if (res.message) {
            appendMessage(res.message);
            window.RoomUI?.publishData('chat', { message: res.message });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('mmChatForm');
        const input = document.getElementById('mmChatInput');
        const fileInput = document.getElementById('mmChatFileInput');

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const val = input?.value.trim();
            if (!val) return;
            try {
                await sendToServer(val);
                input.value = '';
            } catch (err) {
                MeetMind.toast(err.message, 'danger');
            }
        });

        fileInput?.addEventListener('change', async (e) => {
            const file = e.target.files?.[0];
            if (file) {
                try {
                    await sendToServer('Shared an attachment', file.name);
                    fileInput.value = '';
                } catch (err) {
                    MeetMind.toast(err.message, 'danger');
                }
            }
        });
    });

    return { appendEmoji, appendMessage };
})();
