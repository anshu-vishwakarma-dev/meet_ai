<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background:#0B0F1A;">
    <div class="mm-dark-card p-4 p-md-5 text-center w-100" style="max-width:560px;">
        <div class="mm-empty-icon mx-auto mb-3" style="background:rgba(22,163,74,0.18);color:#4ADE80;">
            <i data-lucide="check-circle-2" style="width:26px;height:26px;"></i>
        </div>
        <h2 class="text-white mb-1" style="font-size:24px;">Meeting Completed</h2>
        <p class="mb-4" style="color:#94A3B8;"><?= e($meeting['title']) ?> · <?= e($meeting['id']) ?></p>

        <div class="row g-3 mb-4 text-start">
            <div class="col-6">
                <div class="p-3 rounded-3" style="background:#1E293B;">
                    <div style="font-size:12px;color:#94A3B8;">Meeting Duration</div>
                    <div class="fw-bold text-white fs-5"><?= e($meeting['duration']) ?></div>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 rounded-3" style="background:#1E293B;">
                    <div style="font-size:12px;color:#94A3B8;">Participants</div>
                    <div class="fw-bold text-white fs-5"><?= (int) ($meeting['participant_count'] ?? 1) ?> joined</div>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 text-start mb-4">
            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="film" style="width:17px;height:17px;color:#38BDF8;"></i>
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">Cloud Recording</div>
                        <div style="font-size:11.5px;color:#94A3B8;"><?= $recording ? e($recording['file_path']) : 'Recording disabled or pending' ?></div>
                    </div>
                </div>
                <span class="mm-badge <?= $recording ? 'mm-badge-success' : 'mm-badge-neutral' ?>"><?= $recording ? e($recording['status']) : 'Off' ?></span>
            </div>
            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="sparkles" style="width:17px;height:17px;color:#A78BFA;"></i>
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">AI Summary & Action Items</div>
                        <div style="font-size:11.5px;color:#94A3B8;">Gemini intelligence saved to MySQL</div>
                    </div>
                </div>
                <span class="mm-badge <?= $hasSummary ? 'mm-badge-success' : 'mm-badge-warning' ?>"><?= $hasSummary ? 'Ready' : 'Pending' ?></span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <?php if (empty($guestMode)): ?>
                <a href="<?= e(url('/ai-notes?id=' . $meeting['id'])) ?>" class="btn-mm-ai px-4 py-2">View AI Meeting Notes</a>
                <a href="<?= e(url('/meetings/show?id=' . $meeting['id'])) ?>" class="btn-mm-secondary px-4 py-2" style="background:#1E293B;border-color:#334155;color:#F8FAFC;">View Meeting Details</a>
                <a href="<?= e(url('/dashboard')) ?>" class="btn btn-link text-secondary text-decoration-none w-100 mt-1">Return to Dashboard</a>
            <?php else: ?>
                <a href="<?= e(url('/')) ?>" class="btn-mm-primary px-4 py-2">Return to MeetMind AI Home</a>
            <?php endif; ?>
        </div>
    </div>
</div>
