<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Organizations</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Create, activate/suspend, and inspect tenant usage in MySQL</p>
    </div>
    <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#saCreateOrgModal">
        <i data-lucide="plus" style="width:15px;height:15px;"></i> Create Organization
    </button>
</div>

<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead>
                <tr><th>Code</th><th>Organization</th><th>Owner</th><th>Plan</th><th>Users</th><th>Meetings</th><th>Storage</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td><?= e($org['org_code']) ?></td>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['owner_name'] ?: '—') ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($org['plan_name'] ?: 'Starter') ?></span></td>
                        <td><?= (int) $org['user_count'] ?></td>
                        <td><?= (int) $org['meeting_count'] ?></td>
                        <td><?= round(((float) $org['storage_used_mb']) / 1024, 2) ?> GB / <?= (int) ($org['storage_limit_gb'] ?? 20) ?> GB</td>
                        <td><span class="mm-badge <?= $org['status'] === 'Active' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($org['status']) ?></span></td>
                        <td class="text-end">
                            <button type="button" class="btn-mm-secondary btn-sm py-1 px-2"
                                    onclick="toggleOrgStatus(<?= (int) $org['id'] ?>, '<?= $org['status'] === 'Active' ? 'Suspended' : 'Active' ?>')">
                                <?= $org['status'] === 'Active' ? 'Suspend' : 'Activate' ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="saCreateOrgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Create Organization</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="<?= e(url('/admin/organizations/create')) ?>">
                <?= csrf_field() ?>
                <div class="modal-body d-grid gap-3">
                    <div><label class="mm-label">Organization Name</label><input type="text" name="name" class="mm-input" required></div>
                    <div><label class="mm-label">Owner Email</label><input type="email" name="owner_email" class="mm-input" required></div>
                    <div>
                        <label class="mm-label">Subscription Plan</label>
                        <select name="plan_id" class="mm-select">
                            <?php foreach ($admin['plans'] as $p): ?>
                                <option value="<?= (int) $p['id'] ?>"><?= e($p['name']) ?> ($<?= number_format((float) $p['price_monthly'], 2) ?>/mo)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-mm-primary">Create</button></div>
            </form>
        </div>
    </div>
</div>

<script>
async function toggleOrgStatus(id, status) {
    try {
        await MeetMind.api('<?= e(url('/admin/organizations/toggle')) ?>', { id, status });
        location.reload();
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
</script>
