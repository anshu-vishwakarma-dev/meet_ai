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
                        <div class="fw-semibold"><?= $meeting['waiting_room'] ? 'Waiting Room On' : 'Open Link' ?><?= $meeting['password'] ? ' · Passcode' : '' ?></div>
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
        <div class="mm-card p-4">
            <h5 class="mb-3" style="font-size:15.5px;">Resources & Intelligence</h5>
            <div class="d-grid gap-2">
                <a href="<?= e(url('/ai-notes?id=' . $meeting['id'])) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="sparkles" style="width:15px;height:15px;"></i> View AI Summary</a>
                <a href="<?= e(url('/transcripts')) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="file-text" style="width:15px;height:15px;"></i> Open Transcript</a>
                <a href="<?= e(url('/tasks')) ?>" class="btn-mm-secondary justify-content-start"><i data-lucide="check-square" style="width:15px;height:15px;"></i> Related Action Items</a>
            </div>
        </div>
    </div>
</div>
