window.ChatUI = (() => {
    function appendMessage(sender, initials, color, text) {
        const box = document.getElementById('mmChatMessages');
        if (!box) return;
        const now = new Date();
        const time = now.toTimeString().slice(0, 5);
        const div = document.createElement('div');
        div.className = 'd-flex gap-2';
        div.innerHTML = `
            <span class="mm-avatar mm-avatar-sm" style="background:${color};">${initials}</span>
            <div>
                <div style="font-size:12px;"><strong class="text-white">${sender}</strong> <span class="text-secondary">${time}</span></div>
                <div class="p-2 rounded-3 mt-1" style="background:#1E293B;font-size:13px;">${text}</div>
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

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('mmChatForm');
        const input = document.getElementById('mmChatInput');
        const fileInput = document.getElementById('mmChatFileInput');

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const val = input?.value.trim();
            if (!val) return;
            appendMessage('Aarav Mehta (You)', 'AM', '#5146E5', val.replace(/</g, '&lt;'));
            input.value = '';
        });

        fileInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                appendMessage('Aarav Mehta (You)', 'AM', '#5146E5', `📎 Shared file: <strong>${file.name}</strong>`);
                fileInput.value = '';
            }
        });
    });

    return { appendEmoji };
})();
