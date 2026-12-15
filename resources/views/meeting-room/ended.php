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
                    <div class="fw-bold text-white fs-5">42m 18s</div>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 rounded-3" style="background:#1E293B;">
                    <div style="font-size:12px;color:#94A3B8;">Participants</div>
                    <div class="fw-bold text-white fs-5"><?= (int) ($meeting['participant_count'] ?? 5) ?> joined</div>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 text-start mb-4">
            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="film" style="width:17px;height:17px;color:#38BDF8;"></i>
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">Cloud Recording Processing</div>
                        <div style="font-size:11.5px;color:#94A3B8;">Encrypted MP4 will be available in ~2 minutes</div>
                    </div>
                </div>
                <span class="mm-badge mm-badge-primary">Processing 72%</span>
            </div>
            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="sparkles" style="width:17px;height:17px;color:#A78BFA;"></i>
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">AI Summary & Action Items</div>
                        <div style="font-size:11.5px;color:#94A3B8;">Gemini intelligence extracting key decisions</div>
                    </div>
                </div>
                <span class="mm-badge mm-badge-success">Ready</span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="<?= e(url('/ai-notes')) ?>" class="btn-mm-ai px-4 py-2">View AI Meeting Notes</a>
            <a href="<?= e(url('/meetings/show?id=' . $meeting['id'])) ?>" class="btn-mm-secondary px-4 py-2" style="background:#1E293B;border-color:#334155;color:#F8FAFC;">View Meeting Details</a>
            <a href="<?= e(url('/dashboard')) ?>" class="btn btn-link text-secondary text-decoration-none w-100 mt-1">Return to Dashboard</a>
        </div>
    </div>
</div>
