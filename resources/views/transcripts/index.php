<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meeting Transcripts</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Search speaker turns, highlight key quotes, and jump to recording timestamps</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-mm-secondary" onclick="exportTranscriptTxt()"><i data-lucide="file-text" style="width:15px;height:15px;"></i> Export TXT</button>
        <button type="button" class="btn-mm-secondary" onclick="exportTranscriptDocx()"><i data-lucide="file-down" style="width:15px;height:15px;"></i> Export DOCX</button>
        <button type="button" class="btn-mm-secondary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> Export PDF</button>
    </div>
</div>

<!-- Recording Audio/Video Scrubber -->
<div class="mm-card p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="trPlayBtn" class="btn-mm-primary rounded-circle p-2" style="width:38px;height:38px;" onclick="this.dataset.playing = this.dataset.playing === '1' ? '0' : '1'; MeetMind.toast(this.dataset.playing==='1'?'Playing recording audio':'Paused recording','primary')">
                <i data-lucide="play" style="width:16px;height:16px;"></i>
            </button>
            <div>
                <div class="fw-semibold" style="font-size:13.5px;">Weekly Growth & Enterprise Pipeline Review (MM-4810)</div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Current Position: <strong id="trCurrentPos">00:00:00</strong> / 00:50:00 · Language: <span class="mm-badge mm-badge-primary">EN</span></div>
            </div>
        </div>
        <div class="flex-grow-1" style="max-width:420px;">
            <input type="range" id="trScrubber" class="form-range" min="0" max="3000" value="0" oninput="updateTranscriptPosition(this.value)">
        </div>
    </div>
</div>

<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap gap-2 flex-grow-1">
            <input type="search" id="trSearchInput" class="mm-input" style="max-width:280px;" placeholder="Search spoken words or speaker...">
            <select id="trSpeakerFilter" class="mm-select" style="max-width:190px;">
                <option value="">All Speakers</option>
                <?php foreach (array_unique(array_column($entries, 'speaker')) as $sp): ?>
                    <option><?= e($sp) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="trEditModeToggle">
            <label class="form-check-label" for="trEditModeToggle" style="font-size:13px;">Edit Mode (Authorized)</label>
        </div>
    </div>

    <div class="p-3 d-grid gap-3" id="trEntriesList">
        <?php foreach ($entries as $row): ?>
            <div class="tr-row p-3 rounded-3 border <?= $row['important'] ? 'border-primary-subtle' : '' ?>"
                 data-speaker="<?= e($row['speaker']) ?>"
                 data-text="<?= e(strtolower($row['speaker'] . ' ' . $row['text'])) ?>"
                 style="border-color:var(--mm-border) !important; <?= $row['important'] ? 'background:var(--mm-primary-soft);' : '' ?>">
                <div class="d-flex align-items-start gap-3">
                    <span class="mm-avatar" style="background:<?= e($row['color']) ?>;"><?= e($row['initials']) ?></span>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold"><?= e($row['speaker']) ?></span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" onclick="jumpToTimestamp(<?= (int) $row['seconds'] ?>, '<?= e($row['time']) ?>')">
                                    <?= e($row['time']) ?>
                                </button>
                                <span class="mm-badge mm-badge-neutral"><?= e($row['lang']) ?></span>
                            </div>
                            <button type="button" class="btn-mm-icon" style="width:28px;height:28px;" title="Highlight Important Text" onclick="this.closest('.tr-row').style.background = this.closest('.tr-row').style.background ? '' : 'var(--mm-primary-soft)'; MeetMind.toast('Toggled transcript highlight','success')">
                                <i data-lucide="highlighter" style="width:14px;height:14px;"></i>
                            </button>
                        </div>
                        <div class="tr-spoken-text" style="font-size:14px;line-height:1.6;"><?= e($row['text']) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function jumpToTimestamp(sec, label) {
    document.getElementById('trScrubber').value = sec;
    document.getElementById('trCurrentPos').textContent = label;
    MeetMind.toast(`Recording jumped to ${label}`, 'primary');
}
function updateTranscriptPosition(sec) {
    const h = String(Math.floor(sec / 3600)).padStart(2,'0');
    const m = String(Math.floor((sec % 3600) / 60)).padStart(2,'0');
    const s = String(sec % 60).padStart(2,'0');
    document.getElementById('trCurrentPos').textContent = `${h}:${m}:${s}`;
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
    MeetMind.toast(editable ? 'Transcript editing enabled' : 'Transcript edits saved', 'success');
});
function exportTranscriptTxt() {
    const lines = Array.from(document.querySelectorAll('.tr-row')).map(r => r.innerText.replace(/\n+/g, ' ')).join('\n\n');
    const blob = new Blob([lines], { type: 'text/plain' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'MeetMind-Transcript-MM4810.txt';
    a.click();
    MeetMind.toast('Transcript exported as TXT', 'success');
}
function exportTranscriptDocx() {
    const html = document.getElementById('trEntriesList').innerHTML;
    const blob = new Blob([`<html><body>${html}</body></html>`], { type: 'application/msword' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'MeetMind-Transcript-MM4810.doc';
    a.click();
    MeetMind.toast('Transcript exported as DOCX', 'success');
}
</script>
