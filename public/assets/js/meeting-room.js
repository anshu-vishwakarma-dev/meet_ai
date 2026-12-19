window.RoomUI = (() => {
    let lkRoom = null;
    let participantsMap = new Map();
    let currentPage = 0;
    let pinnedId = null;
    let localStream = null;
    let screenStream = null;
    let micEnabled = true;
    let camEnabled = true;
    let screenSharing = false;
    let handRaised = false;
    let roomSeconds = 0;
    let speechRec = null;
    let captionsOn = false;
    let mediaRecorder = null;
    let recordedChunks = [];
    let isRecording = false;
    let recordStartSec = 0;

    const palette = ['#5146E5', '#8B5CF6', '#0EA5E9', '#16A34A', '#F59E0B', '#EC4899'];

    function pickColor(identity) {
        let sum = 0;
        for (let i = 0; i < identity.length; i++) sum += identity.charCodeAt(i);
        return palette[sum % palette.length];
    }

    function setConnectionStatus(text, cls = 'text-success') {
        const badge = document.getElementById('mmLiveKitStatusBadge');
        if (!badge) return;
        badge.className = `${cls} d-inline-flex align-items-center gap-1`;
        badge.innerHTML = `<i data-lucide="wifi" style="width:12px;height:12px;"></i> ${text}`;
        if (window.lucide) lucide.createIcons({ nodes: [badge] });
    }

    function seedInitialLocalParticipant() {
        const roomEl = document.getElementById('mmLiveRoom');
        const userName = roomEl?.dataset.userName || 'You';
        const prefs = JSON.parse(sessionStorage.getItem('mm_prejoin_prefs') || '{}');
        micEnabled = prefs.mic !== false;
        camEnabled = prefs.cam !== false;
        if (prefs.name) userName;

        participantsMap.set('local', {
            id: 'local',
            identity: 'local',
            name: `${prefs.name || userName} (You)`,
            role: 'Host',
            color: '#5146E5',
            mic: micEnabled,
            cam: camEnabled,
            speaking: false,
            hand: false,
            quality: 'HD',
            videoTrack: null,
            screenTrack: null,
        });

        document.getElementById('ctrlMicBtn')?.classList.toggle('muted', !micEnabled);
        document.getElementById('ctrlCamBtn')?.classList.toggle('muted', !camEnabled);
    }

    function syncRemoteParticipants() {
        if (!lkRoom) return;
        const localId = lkRoom.localParticipant?.identity;
        // Keep local entry, refresh remotes from LiveKit room
        const localEntry = participantsMap.get('local');
        participantsMap.clear();
        if (localEntry) {
            localEntry.identity = localId || 'local';
            participantsMap.set('local', localEntry);
        }

        lkRoom.remoteParticipants.forEach((rp) => {
            let videoTrack = null;
            let screenTrack = null;
            let micOn = false;
            let camOn = false;

            rp.trackPublications.forEach((pub) => {
                if (pub.kind === 'audio' && !pub.isMuted) micOn = true;
                if (pub.kind === 'video') {
                    if (pub.source === LivekitClient.Track.Source.ScreenShare && pub.track) {
                        screenTrack = pub.track;
                    } else if (pub.track && !pub.isMuted) {
                        camOn = true;
                        videoTrack = pub.track;
                    }
                }
            });

            participantsMap.set(rp.identity, {
                id: rp.identity,
                identity: rp.identity,
                name: rp.name || rp.identity,
                role: 'Participant',
                color: pickColor(rp.identity),
                mic: micOn,
                cam: camOn,
                speaking: rp.isSpeaking,
                hand: false,
                quality: 'HD',
                videoTrack,
                screenTrack,
            });
        });
    }

    function renderGrid() {
        const grid = document.getElementById('mmVideoGrid');
        if (!grid) return;
        const all = Array.from(participantsMap.values());
        const perPage = 4;
        const totalPages = Math.max(1, Math.ceil(all.length / perPage));
        if (currentPage >= totalPages) currentPage = 0;

        const slice = all.length > 4 ? all.slice(currentPage * perPage, currentPage * perPage + perPage) : all;

        grid.className = 'mm-video-grid ' + (
            all.length <= 1 ? 'grid-1' :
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
            const isScreen = (p.id === 'local' && screenSharing && !!screenStream) || (p.id !== 'local' && !!p.screenTrack);
            const mirrorVideo = p.id === 'local' && !isScreen;
            const hasLocalMedia = p.id === 'local' && ((screenSharing && screenStream) || (p.cam && (p.videoTrack || localStream)));
            const hasRemoteMedia = p.id !== 'local' && (p.screenTrack || (p.cam && p.videoTrack));

            return `
            <div class="mm-video-tile ${p.speaking ? 'active-speaker' : ''} ${isPinned ? 'pinned' : ''} ${isScreen ? 'is-screen' : ''}" data-tile-id="${p.id}">
                ${(hasLocalMedia || hasRemoteMedia)
                    ? `<video id="vid-${p.id}" class="${mirrorVideo ? 'mm-mirror' : ''}" autoplay ${p.id === 'local' ? 'muted' : ''} playsinline></video>`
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

        // Attach video tracks to rendered <video> tags
        slice.forEach(p => {
            const vidEl = document.getElementById(`vid-${p.id}`);
            if (!vidEl) return;
            if (p.id === 'local') {
                if (screenSharing && screenStream) {
                    vidEl.srcObject = screenStream;
                } else if (p.videoTrack && typeof p.videoTrack.attach === 'function') {
                    p.videoTrack.attach(vidEl);
                } else if (localStream) {
                    vidEl.srcObject = localStream;
                }
            } else {
                const track = p.screenTrack || p.videoTrack;
                if (track && typeof track.attach === 'function') {
                    track.attach(vidEl);
                }
            }
        });

        if (window.lucide) lucide.createIcons({ nodes: [grid] });
        renderParticipantsList();
    }

    function renderParticipantsList(filter = '') {
        const list = document.getElementById('mmParticipantsList');
        if (!list) return;
        const all = Array.from(participantsMap.values()).filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));
        const countEl = document.getElementById('mmParticipantCountLabel');
        if (countEl) countEl.textContent = String(participantsMap.size);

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
                    <button type="button" class="btn btn-sm btn-dark p-1" title="Mic Status">
                        <i data-lucide="${p.mic ? 'mic' : 'mic-off'}" style="width:14px;height:14px;color:${p.mic ? '#4ADE80' : '#F87171'};"></i>
                    </button>
                </div>
            </div>
        `).join('');
        if (window.lucide) lucide.createIcons({ nodes: [list] });
    }

    function publishData(type, payload = {}) {
        if (!lkRoom?.localParticipant) return;
        try {
            const bytes = new TextEncoder().encode(JSON.stringify({ type, ...payload }));
            lkRoom.localParticipant.publishData(bytes, { reliable: true });
        } catch {
            // Ignore if disconnected
        }
    }

    async function connectLiveKit() {
        const roomEl = document.getElementById('mmLiveRoom');
        if (!roomEl) return;
        const lkUrl = roomEl.dataset.livekitUrl;
        const lkToken = roomEl.dataset.livekitToken;

        if (!window.LivekitClient || !lkUrl || !lkToken) {
            setConnectionStatus('Local Media Mode', 'text-info');
            await startFallbackLocalMedia();
            return;
        }

        try {
            const { Room, RoomEvent, Track } = window.LivekitClient;
            lkRoom = new Room({ adaptiveStream: true, dynacast: true });

            lkRoom
                .on(RoomEvent.Connected, async () => {
                    setConnectionStatus('LiveKit Cloud Connected', 'text-success');
                    try {
                        await lkRoom.localParticipant.setMicrophoneEnabled(micEnabled);
                        await lkRoom.localParticipant.setCameraEnabled(camEnabled);
                        const camPub = lkRoom.localParticipant.getTrackPublication(Track.Source.Camera);
                        const localP = participantsMap.get('local');
                        if (localP && camPub?.track) localP.videoTrack = camPub.track;
                    } catch {
                        MeetMind.toast('Connected to LiveKit (no hardware mic/cam detected)', 'warning');
                    }
                    syncRemoteParticipants();
                    renderGrid();
                })
                .on(RoomEvent.ParticipantConnected, () => {
                    syncRemoteParticipants();
                    renderGrid();
                })
                .on(RoomEvent.ParticipantDisconnected, () => {
                    syncRemoteParticipants();
                    renderGrid();
                })
                .on(RoomEvent.TrackSubscribed, (track) => {
                    if (track.kind === 'audio') {
                        const audioEl = track.attach();
                        audioEl.className = 'd-none';
                        document.body.appendChild(audioEl);
                    }
                    syncRemoteParticipants();
                    renderGrid();
                })
                .on(RoomEvent.TrackUnsubscribed, (track) => {
                    track.detach().forEach(el => el.remove());
                    syncRemoteParticipants();
                    renderGrid();
                })
                .on(RoomEvent.TrackMuted, () => { syncRemoteParticipants(); renderGrid(); })
                .on(RoomEvent.TrackUnmuted, () => { syncRemoteParticipants(); renderGrid(); })
                .on(RoomEvent.ActiveSpeakersChanged, (speakers) => {
                    const speakerIds = new Set(speakers.map(s => s.identity));
                    participantsMap.forEach(p => {
                        p.speaking = speakerIds.has(p.identity) || (p.id === 'local' && speakerIds.has(lkRoom.localParticipant?.identity));
                    });
                    renderGrid();
                })
                .on(RoomEvent.DataReceived, (payload, participant) => {
                    try {
                        const data = JSON.parse(new TextDecoder().decode(payload));
                        if (data.type === 'reaction' && data.emoji) {
                            spawnFloatingEmoji(data.emoji);
                        } else if (data.type === 'hand' && participant) {
                            const rp = participantsMap.get(participant.identity);
                            if (rp) { rp.hand = !!data.raised; renderGrid(); }
                        } else if (data.type === 'chat' && data.message && window.ChatUI) {
                            window.ChatUI.appendMessage(data.message);
                        } else if (data.type === 'poll_updated') {
                            refreshPolls();
                        } else if (data.type === 'room_ended' && data.redirect) {
                            location.href = data.redirect;
                        }
                    } catch {
                        // ignore malformed data packets
                    }
                })
                .on(RoomEvent.Disconnected, () => {
                    setConnectionStatus('Disconnected', 'text-danger');
                });

            await lkRoom.connect(lkUrl, lkToken);
        } catch (err) {
            console.warn('LiveKit connection fallback:', err);
            setConnectionStatus('Local Preview (LiveKit offline)', 'text-warning');
            await startFallbackLocalMedia();
        }
    }

    async function startFallbackLocalMedia() {
        if (!navigator.mediaDevices?.getUserMedia) return;
        try {
            localStream = await navigator.mediaDevices.getUserMedia({ video: camEnabled, audio: micEnabled });
            renderGrid();
        } catch {
            // Device unavailable; avatar tile stays visible
        }
    }

    async function initPrejoinMedia() {
        if (!navigator.mediaDevices?.getUserMedia) return;
        try {
            localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            const pv = document.getElementById('prejoinVideo');
            const fb = document.getElementById('prejoinAvatarFallback');
            if (pv) {
                pv.srcObject = localStream;
                pv.classList.remove('d-none');
                fb?.classList.add('d-none');
            }
            if (navigator.mediaDevices.enumerateDevices) {
                const devs = await navigator.mediaDevices.enumerateDevices();
                const micSel = document.getElementById('prejoinMicSelect');
                const spkSel = document.getElementById('prejoinSpeakerSelect');
                if (micSel) {
                    const mics = devs.filter(d => d.kind === 'audioinput');
                    if (mics.length) micSel.innerHTML = mics.map((d, i) => `<option value="${d.deviceId}">${d.label || 'Microphone ' + (i + 1)}</option>`).join('');
                }
                if (spkSel) {
                    const spks = devs.filter(d => d.kind === 'audiooutput');
                    if (spks.length) spkSel.innerHTML = spks.map((d, i) => `<option value="${d.deviceId}">${d.label || 'Speaker ' + (i + 1)}</option>`).join('');
                }
            }
        } catch {
            document.getElementById('prejoinDeviceAlert')?.classList.remove('d-none');
        }
    }

    function togglePanel(name) {
        const target = document.getElementById(`panel-${name}`);
        const isOpen = target && !target.classList.contains('d-none');
        closePanels();
        if (target && !isOpen) target.classList.remove('d-none');
    }

    function closePanels() {
        document.querySelectorAll('.mm-room-panel').forEach(p => p.classList.add('d-none'));
    }

    async function toggleMic() {
        micEnabled = !micEnabled;
        const me = participantsMap.get('local');
        if (me) me.mic = micEnabled;
        document.getElementById('ctrlMicBtn')?.classList.toggle('muted', !micEnabled);
        if (lkRoom?.localParticipant) {
            await lkRoom.localParticipant.setMicrophoneEnabled(micEnabled).catch(() => {});
        } else if (localStream) {
            localStream.getAudioTracks().forEach(t => (t.enabled = micEnabled));
        }
        renderGrid();
    }

    async function toggleCam() {
        camEnabled = !camEnabled;
        const me = participantsMap.get('local');
        if (me) me.cam = camEnabled;
        document.getElementById('ctrlCamBtn')?.classList.toggle('muted', !camEnabled);
        if (lkRoom?.localParticipant) {
            await lkRoom.localParticipant.setCameraEnabled(camEnabled).catch(() => {});
            const camPub = lkRoom.localParticipant.getTrackPublication(window.LivekitClient.Track.Source.Camera);
            if (me) me.videoTrack = camEnabled ? (camPub?.track || null) : null;
        } else if (localStream) {
            localStream.getVideoTracks().forEach(t => (t.enabled = camEnabled));
        }
        renderGrid();
    }

    async function toggleScreenShare() {
        if (!screenSharing) {
            try {
                if (lkRoom?.localParticipant) {
                    await lkRoom.localParticipant.setScreenShareEnabled(true);
                    const pub = lkRoom.localParticipant.getTrackPublication(window.LivekitClient.Track.Source.ScreenShare);
                    if (pub?.track?.mediaStreamTrack) {
                        screenStream = new MediaStream([pub.track.mediaStreamTrack]);
                    }
                } else if (navigator.mediaDevices?.getDisplayMedia) {
                    screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
                }
                const screenVidTrack = screenStream?.getVideoTracks?.()[0];
                if (screenVidTrack) {
                    screenVidTrack.onended = () => {
                        if (screenSharing) toggleScreenShare();
                    };
                }
                screenSharing = true;
            } catch {
                MeetMind.toast('Screen share cancelled or blocked', 'warning');
                return;
            }
        } else {
            if (lkRoom?.localParticipant) {
                await lkRoom.localParticipant.setScreenShareEnabled(false).catch(() => {});
            }
            screenStream?.getTracks().forEach(t => t.stop());
            screenStream = null;
            screenSharing = false;
        }
        document.getElementById('ctrlShareBtn')?.classList.toggle('active-primary', screenSharing);
        document.getElementById('mmScreenShareBanner')?.classList.toggle('d-none', !screenSharing);
        renderGrid();
    }

    function toggleHand() {
        handRaised = !handRaised;
        const me = participantsMap.get('local');
        if (me) me.hand = handRaised;
        document.getElementById('ctrlHandBtn')?.classList.toggle('active-primary', handRaised);
        publishData('hand', { raised: handRaised });
        renderGrid();
    }

    function spawnFloatingEmoji(emoji) {
        const stage = document.getElementById('mmVideoArea');
        if (!stage) return;
        const el = document.createElement('div');
        el.className = 'mm-floating-reaction';
        el.style.left = `${20 + Math.random() * 60}%`;
        el.textContent = emoji;
        stage.appendChild(el);
        setTimeout(() => el.remove(), 2200);
    }

    function sendReaction(emoji) {
        spawnFloatingEmoji(emoji);
        publishData('reaction', { emoji });
    }

    function togglePin(id) {
        pinnedId = pinnedId === id ? null : id;
        renderGrid();
    }

    function toggleLiveCaptions() {
        const btn = document.getElementById('mmLiveCaptionBtn');
        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SR) {
            MeetMind.toast('Browser Speech Recognition is only supported in Chrome/Edge.', 'warning');
            return;
        }
        if (captionsOn && speechRec) {
            speechRec.stop();
            captionsOn = false;
            if (btn) btn.textContent = 'Start Mic Captions';
            return;
        }
        speechRec = new SR();
        speechRec.continuous = true;
        speechRec.interimResults = false;
        speechRec.lang = 'en-US';
        speechRec.onresult = async (ev) => {
            const last = ev.results[ev.results.length - 1];
            const text = last?.[0]?.transcript?.trim();
            if (!text) return;
            const roomEl = document.getElementById('mmLiveRoom');
            const meetingId = Number(roomEl?.dataset.meetingDbId || 0);
            try {
                const res = await MeetMind.api(`${window.MM_BASE || ''}/meeting-room/transcript`, {
                    meeting_id: meetingId,
                    text,
                    seconds: roomSeconds,
                });
                document.getElementById('mmNoTranscriptHint')?.remove();
                const feed = document.getElementById('mmLiveTranscriptFeed');
                if (feed) {
                    feed.innerHTML += `<div class="p-2 rounded-2" style="background:#0F172A;"><span class="fw-semibold text-primary">${res.speaker}</span> <span class="text-secondary ms-1">${res.time}</span><div class="text-light mt-1">${text.replace(/</g, '&lt;')}</div></div>`;
                }
            } catch { /* ignore */ }
        };
        speechRec.start();
        captionsOn = true;
        if (btn) btn.textContent = 'Stop Captions';
        MeetMind.toast('Live mic transcription started (saving to MySQL)', 'success');
    }

    async function askAi(form) {
        const input = form.querySelector('input');
        const q = input?.value.trim();
        if (!q) return;
        const ansBox = document.getElementById('mmRoomAiAnswer');
        ansBox.textContent = 'Querying MeetMind AI...';
        try {
            const res = await MeetMind.api(`${window.MM_BASE || ''}/meeting-room/ask-ai`, { query: q });
            ansBox.textContent = res.answer;
            input.value = '';
        } catch (e) {
            ansBox.textContent = e.message;
        }
    }

    async function uploadRecordedBlob(blob, durationSec) {
        const roomEl = document.getElementById('mmLiveRoom');
        const meetingCode = roomEl?.dataset.meetingId || '';
        if (!meetingCode || !blob || blob.size === 0) return;

        const fd = new FormData();
        fd.append('meeting_code', meetingCode);
        fd.append('duration_seconds', String(Math.max(1, durationSec)));
        fd.append('recording', blob, `${meetingCode}.webm`);

        try {
            MeetMind.toast('Uploading recording to server...', 'primary');
            const res = await fetch(`${window.MM_BASE || ''}/meeting-room/upload-recording`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-Token': MeetMind.getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: fd,
            });
            const data = await res.json().catch(() => ({ ok: false }));
            if (!res.ok || data.ok === false) {
                throw new Error(data.error || 'Recording upload failed');
            }
            MeetMind.toast(`Recording saved (${data.size_mb} MB)!`, 'success');
        } catch (err) {
            MeetMind.toast(err.message || 'Recording upload failed', 'danger');
        }
    }

    function stopAndUploadRecording() {
        return new Promise((resolve) => {
            if (!mediaRecorder || mediaRecorder.state === 'inactive') {
                resolve();
                return;
            }
            const dur = Math.max(1, roomSeconds - recordStartSec);
            mediaRecorder.onstop = async () => {
                const mimeType = mediaRecorder.mimeType || 'video/webm';
                const blob = new Blob(recordedChunks, { type: mimeType });
                recordedChunks = [];
                isRecording = false;
                document.getElementById('ctrlRecordBtn')?.classList.remove('active-danger');
                document.getElementById('mmRecordingBadge')?.classList.add('d-none');
                await uploadRecordedBlob(blob, dur);
                resolve();
            };
            mediaRecorder.stop();
        });
    }

    async function toggleRecording() {
        if (isRecording) {
            await stopAndUploadRecording();
            return;
        }
        if (typeof MediaRecorder === 'undefined') {
            MeetMind.toast('MediaRecorder is not supported in this browser.', 'warning');
            return;
        }

        const tracks = [];
        if (screenSharing && screenStream) {
            screenStream.getVideoTracks().forEach(t => tracks.push(t));
        } else if (lkRoom?.localParticipant) {
            const camPub = lkRoom.localParticipant.getTrackPublication(window.LivekitClient.Track.Source.Camera);
            if (camPub?.track?.mediaStreamTrack) tracks.push(camPub.track.mediaStreamTrack);
        } else if (localStream) {
            localStream.getVideoTracks().forEach(t => tracks.push(t));
        }

        if (lkRoom?.localParticipant) {
            const micPub = lkRoom.localParticipant.getTrackPublication(window.LivekitClient.Track.Source.Microphone);
            if (micPub?.track?.mediaStreamTrack) tracks.push(micPub.track.mediaStreamTrack);
        } else if (localStream) {
            localStream.getAudioTracks().forEach(t => tracks.push(t));
        }

        if (!tracks.length) {
            MeetMind.toast('Turn on mic, camera, or screen share before recording.', 'warning');
            return;
        }

        const stream = new MediaStream(tracks);
        const hasVideo = tracks.some(t => t.kind === 'video');
        const candidates = hasVideo
            ? ['video/webm;codecs=vp8,opus', 'video/webm']
            : ['audio/webm;codecs=opus', 'audio/webm'];
        const chosenMime = candidates.find(m => MediaRecorder.isTypeSupported(m)) || '';

        recordedChunks = [];
        mediaRecorder = chosenMime ? new MediaRecorder(stream, { mimeType: chosenMime }) : new MediaRecorder(stream);
        mediaRecorder.ondataavailable = (ev) => {
            if (ev.data && ev.data.size > 0) recordedChunks.push(ev.data);
        };
        mediaRecorder.start(1000);
        isRecording = true;
        recordStartSec = roomSeconds;
        document.getElementById('ctrlRecordBtn')?.classList.add('active-danger');
        document.getElementById('mmRecordingBadge')?.classList.remove('d-none');
        MeetMind.toast('Meeting recording started', 'success');
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function renderPolls(polls) {
        const list = document.getElementById('mmPollsList');
        if (!list) return;
        if (!polls || !polls.length) {
            list.innerHTML = '<div class="text-secondary text-center py-3" style="font-size:12.5px;">No polls launched yet.</div>';
            return;
        }
        list.innerHTML = polls.map(p => {
            const total = p.total_votes || 0;
            const optsHtml = (p.options || []).map((opt, idx) => {
                const count = (p.counts && p.counts[idx]) ? p.counts[idx] : 0;
                const pct = total > 0 ? Math.round((count / total) * 100) : 0;
                const chosen = p.my_vote === idx;
                return `
                    <button type="button" onclick="RoomUI.votePoll(${p.id}, ${idx})"
                        class="w-100 text-start p-2 rounded-2 border-0 position-relative overflow-hidden mb-1"
                        style="background:${chosen ? 'rgba(81,70,229,0.28)' : '#1E293B'};color:#F8FAFC;font-size:12.5px;">
                        <div style="position:absolute;inset:0 auto 0 0;width:${pct}%;background:rgba(99,102,241,0.28);pointer-events:none;"></div>
                        <div class="position-relative d-flex justify-content-between gap-2">
                            <span>${chosen ? '✓ ' : ''}${escapeHtml(opt)}</span>
                            <span style="color:#94A3B8;">${count} (${pct}%)</span>
                        </div>
                    </button>`;
            }).join('');
            return `
                <div class="p-3 rounded-3" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                    <div class="fw-semibold text-white mb-1" style="font-size:13px;">${escapeHtml(p.question)}</div>
                    <div class="text-secondary mb-2" style="font-size:11px;">By ${escapeHtml(p.created_by_name)} · ${total} vote${total === 1 ? '' : 's'}</div>
                    ${optsHtml}
                </div>`;
        }).join('');
    }

    async function refreshPolls() {
        const roomEl = document.getElementById('mmLiveRoom');
        const meetingId = Number(roomEl?.dataset.meetingDbId || 0);
        const endpoint = roomEl?.dataset.pollsEndpoint || `${window.MM_BASE || ''}/meeting-room/polls`;
        if (!meetingId) return;
        try {
            const res = await MeetMind.api(`${endpoint}?meeting_id=${meetingId}`, {}, 'GET');
            renderPolls(res.polls || []);
        } catch { /* ignore */ }
    }

    async function createPoll(form) {
        const roomEl = document.getElementById('mmLiveRoom');
        const meetingId = Number(roomEl?.dataset.meetingDbId || 0);
        const question = form.question?.value.trim() || '';
        const options = [form.opt1?.value.trim(), form.opt2?.value.trim(), form.opt3?.value.trim()].filter(Boolean);
        if (!question || options.length < 2) {
            MeetMind.toast('Provide a question and at least 2 options.', 'warning');
            return;
        }
        try {
            const res = await MeetMind.api(`${window.MM_BASE || ''}/meeting-room/polls/create`, { meeting_id: meetingId, question, options });
            form.reset();
            renderPolls(res.polls || []);
            publishData('poll_updated', {});
            MeetMind.toast('Live poll launched!', 'success');
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    }

    async function votePoll(pollId, optionIndex) {
        const roomEl = document.getElementById('mmLiveRoom');
        const endpoint = roomEl?.dataset.pollVoteEndpoint || `${window.MM_BASE || ''}/meeting-room/polls/vote`;
        try {
            const res = await MeetMind.api(endpoint, { poll_id: pollId, option_index: optionIndex });
            renderPolls(res.polls || []);
            publishData('poll_updated', {});
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    }

    function endMeeting(code) {
        MeetMind.confirmAction({
            title: 'End meeting for everyone?',
            text: 'Saves recording (if active), generates Gemini AI Summary, and delivers WhatsApp MoM.',
            confirmText: 'End Meeting',
        }, async () => {
            try {
                if (isRecording) {
                    await stopAndUploadRecording();
                }
                const res = await MeetMind.api(`${window.MM_BASE || ''}/meeting-room/end`, { meeting_code: code });
                publishData('room_ended', { redirect: res.redirect });
                await lkRoom?.disconnect();
                location.href = res.redirect;
            } catch (e) {
                MeetMind.toast(e.message, 'danger');
            }
        });
    }

    function nextPage() { currentPage++; renderGrid(); }
    function prevPage() { currentPage = Math.max(0, currentPage - 1); renderGrid(); }

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('prejoinVideo')) {
            initPrejoinMedia();
            const prefs = { mic: true, cam: true, name: document.getElementById('prejoinDisplayName')?.value || '' };
            sessionStorage.setItem('mm_prejoin_prefs', JSON.stringify(prefs));

            document.getElementById('prejoinMicBtn')?.addEventListener('click', function () {
                this.classList.toggle('muted');
                prefs.mic = !this.classList.contains('muted');
                if (localStream) localStream.getAudioTracks().forEach(t => (t.enabled = prefs.mic));
                sessionStorage.setItem('mm_prejoin_prefs', JSON.stringify(prefs));
            });
            document.getElementById('prejoinCamBtn')?.addEventListener('click', function () {
                this.classList.toggle('muted');
                prefs.cam = !this.classList.contains('muted');
                document.getElementById('prejoinVideo')?.classList.toggle('d-none', !prefs.cam);
                document.getElementById('prejoinAvatarFallback')?.classList.toggle('d-none', prefs.cam);
                if (localStream) localStream.getVideoTracks().forEach(t => (t.enabled = prefs.cam));
                sessionStorage.setItem('mm_prejoin_prefs', JSON.stringify(prefs));
            });
            document.getElementById('prejoinDisplayName')?.addEventListener('input', function () {
                prefs.name = this.value.trim();
                sessionStorage.setItem('mm_prejoin_prefs', JSON.stringify(prefs));
            });
        }
        if (document.getElementById('mmLiveRoom')) {
            seedInitialLocalParticipant();
            renderGrid();
            connectLiveKit();
            refreshPolls();
            document.getElementById('mmParticipantSearch')?.addEventListener('input', (e) => renderParticipantsList(e.target.value));
            setInterval(() => {
                roomSeconds++;
                const h = String(Math.floor(roomSeconds / 3600)).padStart(2, '0');
                const m = String(Math.floor((roomSeconds % 3600) / 60)).padStart(2, '0');
                const s = String(roomSeconds % 60).padStart(2, '0');
                const el = document.getElementById('mmMeetingTimer');
                if (el) el.textContent = `${h}:${m}:${s}`;
            }, 1000);
        }
    });

    return {
        togglePanel, closePanels, toggleMic, toggleCam, toggleScreenShare,
        toggleHand, sendReaction, togglePin, toggleLiveCaptions, askAi, endMeeting,
        toggleRecording, createPoll, votePoll, refreshPolls,
        publishData, nextPage, prevPage
    };
})();
