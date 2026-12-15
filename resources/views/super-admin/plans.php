<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Subscription Plans</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure meeting, participant, recording storage, and AI usage limits</p>
    </div>
    <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#saPlanModal"><i data-lucide="plus" style="width:15px;height:15px;"></i> Create Plan</button>
</div>

<div class="row g-4">
    <?php foreach ($admin['plans'] as $plan): ?>
        <div class="col-md-4">
            <div class="mm-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h4 style="font-size:18px;"><?= e($plan['name']) ?></h4>
                        <span class="mm-badge mm-badge-success">Active</span>
                    </div>
                    <div class="mb-3" style="font-family:Manrope,sans-serif;font-size:28px;font-weight:800;color:var(--mm-primary);"><?= e($plan['price']) ?></div>
                    <ul class="list-unstyled d-grid gap-2 mb-4" style="font-size:13px;">
                        <li><strong>Meetings:</strong> <?= e($plan['meetings_limit']) ?></li>
                        <li><strong>Participants:</strong> <?= e($plan['participants_limit']) ?></li>
                        <li><strong>Storage:</strong> <?= e($plan['storage_limit']) ?></li>
                        <li><strong>AI Quota:</strong> <?= e($plan['ai_limit']) ?></li>
                        <li><strong>Subscribers:</strong> <?= (int) $plan['subscribers'] ?> orgs</li>
                    </ul>
                </div>
                <button type="button" class="btn-mm-secondary w-100" data-bs-toggle="modal" data-bs-target="#saPlanModal">Edit Limits & Features</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="saPlanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Configure Subscription Plan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form onsubmit="event.preventDefault(); bootstrap.Modal.getInstance(document.getElementById('saPlanModal')).hide(); MeetMind.toast('Subscription plan saved!','success');">
                <div class="modal-body d-grid gap-3">
                    <div><label class="mm-label">Plan Name</label><input type="text" class="mm-input" value="Enterprise"></div>
                    <div class="row g-2">
                        <div class="col-6"><label class="mm-label">Participant Limit</label><input type="number" class="mm-input" value="500"></div>
                        <div class="col-6"><label class="mm-label">Storage Limit (GB)</label><input type="number" class="mm-input" value="500"></div>
                    </div>
                    <div><label class="mm-label">AI Token Quota</label><input type="text" class="mm-input" value="10M tokens / month"></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Enable Gemini AI Meeting Intelligence</label></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-mm-primary">Save Plan</button></div>
            </form>
        </div>
    </div>
</div>
