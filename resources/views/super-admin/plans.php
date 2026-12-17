<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Subscription Plans</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure meeting, participant, recording storage, and AI token limits</p>
    </div>
    <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#saPlanModal"><i data-lucide="plus" style="width:15px;height:15px;"></i> Create Plan</button>
</div>

<div class="row g-4">
    <?php foreach ($admin['plans'] as $plan): ?>
        <div class="col-md-4">
            <div class="mm-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 style="font-size:18px;"><?= e($plan['name']) ?></h4>
                    <span class="mm-badge mm-badge-success">Active</span>
                </div>
                <div class="mb-3" style="font-family:Manrope,sans-serif;font-size:28px;font-weight:800;color:var(--mm-primary);">$<?= number_format((float) $plan['price_monthly'], 2) ?><span style="font-size:13px;color:var(--mm-text-secondary);">/mo</span></div>
                <ul class="list-unstyled d-grid gap-2 mb-0" style="font-size:13px;">
                    <li><strong>Meetings:</strong> <?= e($plan['meetings_limit']) ?></li>
                    <li><strong>Participants:</strong> <?= (int) $plan['participants_limit'] ?> / meeting</li>
                    <li><strong>Storage:</strong> <?= (int) $plan['storage_limit_gb'] ?> GB</li>
                    <li><strong>AI Quota:</strong> <?= number_format((int) $plan['ai_token_limit']) ?> tokens</li>
                </ul>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="saPlanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Create Subscription Plan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="<?= e(url('/admin/plans/create')) ?>">
                <?= csrf_field() ?>
                <div class="modal-body d-grid gap-3">
                    <div class="row g-2">
                        <div class="col-7"><label class="mm-label">Plan Name</label><input type="text" name="name" class="mm-input" placeholder="Scale Plus" required></div>
                        <div class="col-5"><label class="mm-label">Price ($/mo)</label><input type="number" step="0.01" name="price_monthly" class="mm-input" value="99" required></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><label class="mm-label">Participant Limit</label><input type="number" name="participants_limit" class="mm-input" value="250"></div>
                        <div class="col-6"><label class="mm-label">Storage Limit (GB)</label><input type="number" name="storage_limit_gb" class="mm-input" value="250"></div>
                    </div>
                    <div><label class="mm-label">AI Token Quota / Month</label><input type="number" name="ai_token_limit" class="mm-input" value="5000000"></div>
                    <div class="form-check form-switch"><input class="form-check-input" name="ai_enabled" type="checkbox" checked><label class="form-check-label">Enable Gemini AI Meeting Intelligence</label></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-mm-primary">Create Plan</button></div>
            </form>
        </div>
    </div>
</div>
