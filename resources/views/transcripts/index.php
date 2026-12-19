<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meeting Transcripts</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Search speaker turns, highlight important quotes, and edit transcript lines</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($meetings): ?>
        <select class="mm-select" style="width:auto;" onchange="location.href='<?= e(url('/transcripts?id=')) ?>'+this.value">
            <?php foreach ($meetings as $m): ?>
                <option value="<?= e($m['id']) ?>" <?= ($selectedMeeting && $m['id'] === $selectedMeeting['id']) ? 'selected' : '' ?>><?= e($m['id'] . ' — ' . $m['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php endif; ?>
        <button type="button" class="btn-mm-secondary" onclick="exportTranscriptTxt()"><i data-lucide="file-text" style="width:15px;height:15px;"></i> Export TXT</button>
        <button type="button" class="btn-mm-secondary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> PDF</button>
    </div>
</div>

<!-- Recording Audio/Video Scrubber -->
<div class="mm-card p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="trPlayBtn" class="btn-mm-primary rounded-circle p-2" style="width:38px;height:38px;" onclick="toggleTranscriptPlayback(this)">
                <i data-lucide="play" style="width:16px;height:16px;"></i>
            </button>
            <div>
                <div class="fw-semibold" style="font-size:13.5px;">
                    <?= e($selectedMeeting['title'] ?? 'No meeting selected') ?>
                    <?php if (!empty($hasRealRecording)): ?>
                        <span class="mm-badge mm-badge-success ms-1">Recording Ready (<?= e($recording['file_size_mb']) ?> MB)</span>
                    <?php endif; ?>
                </div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Position: <strong id="trCurrentPos">00:00:00</strong> · <?= count($entries) ?> transcript turns</div>
            </div>
        </div>
        <div class="flex-grow-1" style="max-width:420px;">
            <?php $maxDuration = !empty($recording['duration_seconds']) ? max(60, (int) $recording['duration_seconds']) : 3000; ?>
            <input type="range" id="trScrubber" class="form-range" min="0" max="<?= $maxDuration ?>" value="0" oninput="seekTranscriptRecording(this.value)">
        </div>
    </div>
    <?php if (!empty($hasRealRecording) && $selectedMeeting): ?>
        <div class="mt-3 pt-3 border-top" style="border-color:var(--mm-border) !important;">
            <video id="trMediaPlayer" controls preload="metadata" class="w-100 rounded-3" style="max-height:280px;background:#0F172A;" src="<?= e(url('/recordings/stream?id=' . $selectedMeeting['id'])) ?>"></video>
        </div>
    <?php endif; ?>
</div>

<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap gap-2 flex-grow-1">
            <input type="search" id="trSearchInput" class="mm-input" style="max-width:280px;" placeholder="Search spoken words or speaker...">
            <select id="trSpeakerFilter" class="mm-select" style="max-width:190px;">
                <option value="">All Speakers</option>
                <?php foreach (array_unique(array_column($entries, 'speaker_name')) as $sp): ?>
                    <option><?= e($sp) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="trEditModeToggle">
            <label class="form-check-label" for="trEditModeToggle" style="font-size:13px;">Edit Mode</label>
        </div>
    </div>

    <div class="p-3 d-grid gap-3" id="trEntriesList">
        <?php foreach ($entries as $row): ?>
            <div class="tr-row p-3 rounded-3 border"
                 data-id="<?= (int) $row['id'] ?>"
                 data-speaker="<?= e($row['speaker_name']) ?>"
                 data-text="<?= e(strtolower($row['speaker_name'] . ' ' . $row['spoken_text'])) ?>"
                 style="border-color:var(--mm-border) !important; <?= $row['is_important'] ? 'background:var(--mm-primary-soft);' : '' ?>">
                <div class="d-flex align-items-start gap-3">
                    <span class="mm-avatar" style="background:<?= e($row['speaker_color']) ?>;"><?= e(initials($row['speaker_name'])) ?></span>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold"><?= e($row['speaker_name']) ?></span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" onclick="jumpToTimestamp(<?= (int) $row['timestamp_seconds'] ?>, '<?= e($row['timestamp_label']) ?>')">
                                    <?= e($row['timestamp_label']) ?>
                                </button>
                                <span class="mm-badge mm-badge-neutral"><?= e($row['language_code']) ?></span>
                            </div>
                            <button type="button" class="btn-mm-icon" style="width:28px;height:28px;" title="Highlight Important Text" onclick="toggleImportant(<?= (int) $row['id'] ?>, this)">
                                <i data-lucide="highlighter" style="width:14px;height:14px;"></i>
                            </button>
                        </div>
                        <div class="tr-spoken-text" onblur="saveTranscriptLine(<?= (int) $row['id'] ?>, this)" style="font-size:14px;line-height:1.6;"><?= e($row['spoken_text']) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($entries)): ?>
            <?php \App\Helpers\View::partial('components/empty-state', ['title' => 'No transcript entries yet', 'message' => 'Transcript lines appear automatically after live meetings or can be recorded during a call.']); ?>
        <?php endif; ?>
    </div>
</div>

<script>
const trPlayer = document.getElementById('trMediaPlayer');
if (trPlayer) {
    trPlayer.addEventListener('loadedmetadata', () => {
        if (isFinite(trPlayer.duration) && trPlayer.duration > 0) {
            const sc = document.getElementById('trScrubber');
            if (sc) sc.max = Math.floor(trPlayer.duration);
        }
    });
    trPlayer.addEventListener('timeupdate', () => {
        const sec = Math.floor(trPlayer.currentTime || 0);
        const sc = document.getElementById('trScrubber');
        if (sc) sc.value = sec;
        updateTranscriptPosition(sec);
    });
}
function toggleTranscriptPlayback(btn) {
    if (trPlayer) {
        if (trPlayer.paused) {
            trPlayer.play().catch(() => {});
            btn.dataset.playing = '1';
        } else {
            trPlayer.pause();
            btn.dataset.playing = '0';
        }
        return;
    }
    btn.dataset.playing = btn.dataset.playing === '1' ? '0' : '1';
    MeetMind.toast(btn.dataset.playing === '1' ? 'No recorded media file attached for this meeting yet.' : 'Paused', 'warning');
}
function seekTranscriptRecording(sec) {
    updateTranscriptPosition(sec);
    if (trPlayer) {
        trPlayer.currentTime = Number(sec);
    }
}
function jumpToTimestamp(sec, label) {
    const sc = document.getElementById('trScrubber');
    if (sc) sc.value = sec;
    document.getElementById('trCurrentPos').textContent = label;
    if (trPlayer) {
        trPlayer.currentTime = Number(sec);
        trPlayer.play().catch(() => {});
    }
    MeetMind.toast(`Recording jumped to ${label}`, 'primary');
}
function updateTranscriptPosition(sec) {
    const h = String(Math.floor(sec / 3600)).padStart(2,'0');
    const m = String(Math.floor((sec % 3600) / 60)).padStart(2,'0');
    const s = String(sec % 60).padStart(2,'0');
    document.getElementById('trCurrentPos').textContent = `${h}:${m}:${s}`;
}
async function toggleImportant(id, btn) {
    try {
        await MeetMind.api('<?= e(url('/transcripts/toggle-important')) ?>', { id });
        const row = btn.closest('.tr-row');
        row.style.background = row.style.background ? '' : 'var(--mm-primary-soft)';
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
async function saveTranscriptLine(id, el) {
    if (el.contentEditable !== 'true') return;
    try {
        await MeetMind.api('<?= e(url('/transcripts/update')) ?>', { id, text: el.textContent.trim() });
        MeetMind.toast('Transcript edit saved', 'success');
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
function filterTranscript() {
    const q = (document.getElementById('trSearchInput')?.value || '').trim().toLowerCase();
    const sp = document.getElementById('trSpeakerFilter')?.value || '';
    document.querySelectorAll('.tr-row').forEach(r => {
        const show = (!q || r.dataset.text.includes(q)) && (!sp || r.dataset.speaker === sp);
        r.classList.toggle('d-none', !show);
    });
}
document.getElementById('trSearchInput')?.addEventListener('input', filterTranscript);
document.getElementById('trSpeakerFilter')?.addEventListener('change', filterTranscript);
document.getElementById('trEditModeToggle')?.addEventListener('change', (e) => {
    const editable = e.target.checked;
    document.querySelectorAll('.tr-spoken-text').forEach(el => el.contentEditable = editable ? 'true' : 'false');
    MeetMind.toast(editable ? 'Edit mode ON (changes save on blur)' : 'Edit mode OFF', 'primary');
});
function exportTranscriptTxt() {
    const lines = Array.from(document.querySelectorAll('.tr-row')).map(r => r.innerText.replace(/\n+/g, ' ')).join('\n\n');
    const blob = new Blob([lines], { type: 'text/plain' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'MeetMind-Transcript.txt';
    a.click();
}
</script>
