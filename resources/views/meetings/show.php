<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="mm-badge mm-badge-primary"><?= e($meeting['id']) ?></span>
            <span class="mm-badge mm-badge-neutral"><?= e($meeting['department']) ?></span>
            <span class="mm-badge mm-badge-success"><?= e($meeting['status']) ?></span>
        </div>
        <h2 style="font-size:22px;"><?= e($meeting['title']) ?></h2>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-mm-secondary" data-bs-toggle="modal" data-bs-target="#mmWaReminderModal">
            <i data-lucide="message-circle" style="width:15px;height:15px;color:#16A34A;"></i> Send WhatsApp
        </button>
        <button type="button" class="btn-mm-secondary" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Invite link copied!')">
            <i data-lucide="link" style="width:15px;height:15px;"></i> Copy Invite Link
        </button>
        <a href="<?= e(url('/ai-notes?id=' . $meeting['id'])) ?>" class="btn-mm-ai">
            <i data-lucide="sparkles" style="width:15px;height:15px;"></i> AI Meeting Notes
        </a>
        <a href="<?= e(url('/meeting-room/prejoin?id=' . $meeting['id'])) ?>" class="btn-mm-primary">
            <i data-lucide="video" style="width:15px;height:15px;"></i> Join Meeting
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mm-card mb-4">
            <div class="mm-card-header"><h5 style="font-size:15.5px;">Overview</h5></div>
            <div class="mm-card-body">
                <p style="color:var(--mm-text-secondary);"><?= e($meeting['description']) ?></p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-4">
                        <div style="font-size:12px;color:var(--mm-text-secondary);">Schedule</div>
                        <div class="fw-semibold"><?= e($meeting['date']) ?> · <?= e($meeting['time']) ?></div>
                    </div>
                    <div class="col-sm-4">
                        <div style="font-size:12px;color:var(--mm-text-secondary);">Duration & Timezone</div>
                        <div class="fw-semibold"><?= e($meeting['duration']) ?> (<?= e($meeting['timezone']) ?>)</div>
                    </div>
                    <div class="col-sm-4">
                        <div style="font-size:12px;color:var(--mm-text-secondary);">Security</div>
                        <div class="fw-semibold"><?= $meeting['waiting_room'] ? 'Waiting Room On' : 'Open Link' ?><?= !empty($meeting['meeting_password']) ? ' · Passcode' : '' ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mm-card">
            <div class="mm-card-header">
                <h5 style="font-size:15.5px;">Participants (<?= count($meeting['participants']) ?>)</h5>
            </div>
            <div class="mm-card-body d-grid gap-2">
                <?php foreach ($meeting['participants'] as $p): ?>
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:var(--mm-surface-subtle);">
                        <div class="d-flex align-items-center gap-2">
                            <span class="mm-avatar mm-avatar-sm" style="background:<?= e($p['color']) ?>;"><?= e(initials($p['name'])) ?></span>
                            <div>
                                <div class="fw-semibold" style="font-size:13.5px;"><?= e($p['name']) ?></div>
                                <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($p['dept']) ?></div>
                            </div>
                        </div>
                        <span class="mm-badge mm-badge-neutral"><?= e($p['role']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mm-card p-4 mb-4">
            <h5 class="mb-3" style="font-size:15.5px;">Resources & Intelligence</h5>
            <div class="d-grid gap-2">
                <a href="<?= e(url('/ai-notes?id=' . $meeting['id'])) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="sparkles" style="width:15px;height:15px;"></i> View AI Summary</a>
                <a href="<?= e(url('/transcripts?id=' . $meeting['id'])) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="file-text" style="width:15px;height:15px;"></i> Open Transcript</a>
                <a href="<?= e(url('/tasks')) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="check-square" style="width:15px;height:15px;"></i> Related Action Items</a>
            </div>
        </div>
        <div class="mm-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h5 class="mb-0" style="font-size:15.5px;">Meeting Recording</h5>
                <span class="mm-badge <?= !empty($hasRealRecording) ? 'mm-badge-success' : 'mm-badge-neutral' ?>"><?= !empty($hasRealRecording) ? e($recording['file_size_mb'] . ' MB') : 'None' ?></span>
            </div>
            <?php if (!empty($hasRealRecording)): ?>
                <video controls preload="metadata" class="w-100 rounded-3 mt-2" style="background:#0F172A;max-height:220px;" src="<?= e(url('/recordings/stream?id=' . $meeting['id'])) ?>"></video>
            <?php else: ?>
                <p class="mb-0" style="font-size:12.5px;color:var(--mm-text-secondary);">Start recording inside the Live Meeting Room to save video/audio here.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Send WhatsApp Reminder Modal -->
<div class="modal fade" id="mmWaReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Send WhatsApp Meeting Invite</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="event.preventDefault(); sendMeetingWa();">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">WhatsApp Number(s)</label>
                        <input id="waModalNumbers" type="text" class="mm-input" value="<?= e($meeting['whatsapp_numbers'] ?? '') ?>" placeholder="e.g., 8090910253">
                    </div>
                    <div>
                        <label class="mm-label">Channel ID (Optional)</label>
                        <input id="waModalChannel" type="text" class="mm-input" value="<?= e($meeting['whatsapp_channel_id'] ?? '') ?>" placeholder="Leave blank for direct number only">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn-mm-primary">Send via Wapzapp</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
async function sendMeetingWa() {
    try {
        const res = await MeetMind.api('<?= e(url('/meetings/whatsapp')) ?>', {
            meeting_code: '<?= e($meeting['id']) ?>',
            numbers: document.getElementById('waModalNumbers').value,
            channel_id: document.getElementById('waModalChannel').value,
        });
        bootstrap.Modal.getInstance(document.getElementById('mmWaReminderModal'))?.hide();
        MeetMind.toast(res.message, 'success');
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
</script>
