window.RoomUI = (() => {
    const baseParticipants = [
        { id: 'local', name: 'Aarav Mehta (You)', role: 'Host', color: '#5146E5', mic: true, cam: true, speaking: true, hand: false, quality: 'HD' },
        { id: 'p2', name: 'Elena Rostova', role: 'Co-Host', color: '#8B5CF6', mic: true, cam: false, speaking: false, hand: false, quality: 'HD' },
        { id: 'p3', name: 'Marcus Vance', role: 'Participant', color: '#0EA5E9', mic: false, cam: false, speaking: false, hand: true, quality: 'HD' },
        { id: 'p4', name: 'Priya Nair', role: 'Participant', color: '#16A34A', mic: true, cam: false, speaking: false, hand: false, quality: 'Good' },
        { id: 'p5', name: 'Lucas Chen', role: 'Participant', color: '#F59E0B', mic: false, cam: false, speaking: false, hand: false, quality: 'HD' },
        { id: 'p6', name: 'Nadia Patel', role: 'Participant', color: '#EC4899', mic: true, cam: false, speaking: false, hand: false, quality: 'Good' },
    ];

    const simCounts = [4, 1, 2, 6];
    let simIndex = 0;
    let currentPage = 0;
    let pinnedId = null;
    let localStream = null;
    let screenSharing = false;
    let recording = true;

    function getVisibleParticipants() {
        const count = simCounts[simIndex];
        return baseParticipants.slice(0, count);
    }

    function renderGrid() {
        const grid = document.getElementById('mmVideoGrid');
        if (!grid) return;
        const all = getVisibleParticipants();
        const perPage = 4;
        const totalPages = Math.ceil(all.length / perPage);
        if (currentPage >= totalPages) currentPage = 0;

        const slice = all.length > 4 ? all.slice(currentPage * perPage, currentPage * perPage + perPage) : all;

        grid.className = 'mm-video-grid ' + (
            all.length === 1 ? 'grid-1' :
            all.length === 2 ? 'grid-2' :
            all.length <= 4 ? 'grid-4' : 'grid-many'
        );

        const pagEl = document.getElementById('mmGridPagination');
        if (pagEl) {
            pagEl.classList.toggle('d-none', totalPages <= 1);
            pagEl.classList.toggle('d-flex', totalPages > 1);
            const lbl = document.getElementById('mmPageLabel');
            if (lbl) lbl.textContent = `${currentPage + 1}/${totalPages}`;
        }

        const summary = document.getElementById('mmGridSummary');
        if (summary) summary.textContent = `${all.length} Participant${all.length > 1 ? 's' : ''} · Adaptive Grid`;

        grid.innerHTML = slice.map(p => {
            const isPinned = pinnedId === p.id;
            const initials = p.name.replace('(You)', '').trim().split(/\s+/).map(w => w[0]).join('').slice(0, 2).toUpperCase();
            return `
            <div class="mm-video-tile ${p.speaking ? 'active-speaker' : ''} ${isPinned ? 'pinned' : ''}">
                ${p.id === 'local' && localStream && p.cam
                    ? `<video id="mmLocalVideoEl" autoplay muted playsinline></video>`
                    : `<div class="mm-tile-avatar" style="background:${p.color};">${initials}</div>`
                }
                <div class="mm-tile-overlay-top">
                    <div class="d-flex gap-1">
                        ${p.hand ? `<span class="mm-tile-pill" style="background:rgba(245,158,11,0.88);color:#111827;"><i data-lucide="hand" style="width:13px;height:13px;"></i> Raised Hand</span>` : ''}
                    </div>
                    <button type="button" class="mm-tile-pill border-0" onclick="RoomUI.togglePin('${p.id}')" title="Pin Participant">
                        <i data-lucide="pin" style="width:13px;height:13px;"></i>
                    </button>
                </div>
                <div class="mm-tile-overlay-bottom">
                    <span class="mm-tile-pill">
                        <i data-lucide="${p.mic ? 'mic' : 'mic-off'}" style="width:13px;height:13px;color:${p.mic ? '#4ADE80' : '#F87171'};"></i>
                        <span>${p.name}</span>
                    </span>
                    <span class="mm-tile-pill" style="font-size:11px;color:#94A3B8;">
                        <i data-lucide="signal" style="width:12px;height:12px;color:#4ADE80;"></i> ${p.quality}
                    </span>
                </div>
            </div>`;
        }).join('');

        const localVid = document.getElementById('mmLocalVideoEl');
        if (localVid && localStream) {
            localVid.srcObject = localStream;
        }
        if (window.lucide) lucide.createIcons({ nodes: [grid] });
        renderParticipantsList();
    }

    function renderParticipantsList(filter = '') {
        const list = document.getElementById('mmParticipantsList');
        if (!list) return;
        const all = getVisibleParticipants().filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));
        const countEl = document.getElementById('mmParticipantCountLabel');
        if (countEl) countEl.textContent = String(getVisibleParticipants().length);

        list.innerHTML = all.map(p => `
            <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:#1E293B;">
                <div class="d-flex align-items-center gap-2 min-width-0">
                    <span class="mm-avatar mm-avatar-sm" style="background:${p.color};">${p.name.slice(0,2).toUpperCase()}</span>
                    <div class="min-width-0">
                        <div class="text-white fw-semibold text-truncate" style="font-size:12.5px;">${p.name}</div>
                        <span class="badge bg-secondary" style="font-size:10px;">${p.role}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-sm btn-dark p-1" title="Mute (Host)" onclick="RoomUI.muteParticipant('${p.id}')">
                        <i data-lucide="${p.mic ? 'mic' : 'mic-off'}" style="width:14px;height:14px;color:${p.mic ? '#4ADE80' : '#F87171'};"></i>
                    </button>
                    ${p.id !== 'local' ? `
                    <button type="button" class="btn btn-sm btn-dark p-1 text-danger" title="Remove (Host)" onclick="MeetMind.toast('Removed ${p.name} from room','warning')">
                        <i data-lucide="user-minus" style="width:14px;height:14px;"></i>
                    </button>` : ''}
                </div>
            </div>
        `).join('');
        if (window.lucide) lucide.createIcons({ nodes: [list] });
    }

    async function initMedia(isPrejoin) {
        if (!navigator.mediaDevices?.getUserMedia) return;
        try {
            localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            if (isPrejoin) {
                const pv = document.getElementById('prejoinVideo');
                const fb = document.getElementById('prejoinAvatarFallback');
                if (pv) {
                    pv.srcObject = localStream;
                    pv.classList.remove('d-none');
                    fb?.classList.add('d-none');
                }
            } else {
                renderGrid();
            }
        } catch (err) {
            if (isPrejoin) {
                document.getElementById('prejoinDeviceAlert')?.classList.remove('d-none');
            }
        }
    }

    function togglePanel(name) {
        const target = document.getElementById(`panel-${name}`);
        const isOpen = target && !target.classList.contains('d-none');
        closePanels();
        if (target && !isOpen) {
            target.classList.remove('d-none');
            if (name === 'chat') document.getElementById('mmChatUnreadDot')?.classList.add('d-none');
        }
    }

    function closePanels() {
        document.querySelectorAll('.mm-room-panel').forEach(p => p.classList.add('d-none'));
    }

    function toggleMic() {
        const me = baseParticipants[0];
        me.mic = !me.mic;
        document.getElementById('ctrlMicBtn')?.classList.toggle('muted', !me.mic);
        if (localStream) localStream.getAudioTracks().forEach(t => (t.enabled = me.mic));
        renderGrid();
    }

    function toggleCam() {
        const me = baseParticipants[0];
        me.cam = !me.cam;
        document.getElementById('ctrlCamBtn')?.classList.toggle('muted', !me.cam);
        if (localStream) localStream.getVideoTracks().forEach(t => (t.enabled = me.cam));
        renderGrid();
    }

    async function toggleScreenShare() {
        screenSharing = !screenSharing;
        document.getElementById('ctrlShareBtn')?.classList.toggle('active-primary', screenSharing);
        document.getElementById('mmScreenShareBanner')?.classList.toggle('d-none', !screenSharing);
        MeetMind.toast(screenSharing ? 'Screen sharing started' : 'Screen sharing stopped', 'primary');
    }

    function toggleHand() {
        const me = baseParticipants[0];
        me.hand = !me.hand;
        document.getElementById('ctrlHandBtn')?.classList.toggle('active-primary', me.hand);
        renderGrid();
    }

    function sendReaction(emoji) {
        const stage = document.getElementById('mmVideoArea');
        if (!stage) return;
        const el = document.createElement('div');
        el.className = 'mm-floating-reaction';
        el.style.left = `${20 + Math.random() * 60}%`;
        el.textContent = emoji;
        stage.appendChild(el);
        setTimeout(() => el.remove(), 2200);
    }

    function togglePin(id) {
        pinnedId = pinnedId === id ? null : id;
        renderGrid();
    }

    function muteParticipant(id) {
        const p = baseParticipants.find(x => x.id === id);
        if (!p) return;
        p.mic = !p.mic;
        renderGrid();
        MeetMind.toast(`${p.mic ? 'Unmuted' : 'Muted'} ${p.name}`, 'primary');
    }

    function toggleRecording() {
        recording = !recording;
        document.getElementById('mmRecordingBadge')?.classList.toggle('d-none', !recording);
        MeetMind.toast(recording ? 'Recording resumed' : 'Recording paused', 'warning');
    }

    function cycleSimulatedCount() {
        simIndex = (simIndex + 1) % simCounts.length;
        currentPage = 0;
        renderGrid();
    }

    function nextPage() { currentPage++; renderGrid(); }
    function prevPage() { currentPage = Math.max(0, currentPage - 1); renderGrid(); }

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('prejoinVideo')) {
            initMedia(true);
            document.getElementById('prejoinMicBtn')?.addEventListener('click', function () { this.classList.toggle('muted'); });
            document.getElementById('prejoinCamBtn')?.addEventListener('click', function () {
                this.classList.toggle('muted');
                document.getElementById('prejoinVideo')?.classList.toggle('d-none');
                document.getElementById('prejoinAvatarFallback')?.classList.toggle('d-none');
            });
        }
        if (document.getElementById('mmLiveRoom')) {
            initMedia(false);
            renderGrid();
            document.getElementById('mmParticipantSearch')?.addEventListener('input', (e) => renderParticipantsList(e.target.value));
            let sec = 14 * 60 + 22;
            setInterval(() => {
                sec++;
                const h = String(Math.floor(sec / 3600)).padStart(2, '0');
                const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                const el = document.getElementById('mmMeetingTimer');
                if (el) el.textContent = `${h}:${m}:${s}`;
            }, 1000);
        }
    });

    return {
        togglePanel, closePanels, toggleMic, toggleCam, toggleScreenShare,
        toggleHand, sendReaction, togglePin, muteParticipant, toggleRecording,
        cycleSimulatedCount, nextPage, prevPage
    };
})();
