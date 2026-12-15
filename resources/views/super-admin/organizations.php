<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Organizations</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Create, edit, activate/deactivate, and inspect tenant usage</p>
    </div>
    <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#saCreateOrgModal">
        <i data-lucide="plus" style="width:15px;height:15px;"></i> Create Organization
    </button>
</div>

<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead>
                <tr><th>ID</th><th>Organization</th><th>Owner</th><th>Plan</th><th>Users</th><th>Meetings</th><th>Storage</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td><?= e($org['id']) ?></td>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['owner']) ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($org['plan']) ?></span></td>
                        <td><?= (int) $org['users'] ?></td>
                        <td><?= (int) $org['meetings'] ?></td>
                        <td><?= e($org['storage']) ?></td>
                        <td><span class="mm-badge <?= $org['status'] === 'Active' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($org['status']) ?></span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn-mm-secondary btn-sm py-1 px-2" onclick="MeetMind.toast('Inspecting <?= e($org['name']) ?> usage & subscription','primary')">Usage</button>
                                <button type="button" class="btn-mm-secondary btn-sm py-1 px-2" onclick="MeetMind.confirmAction({title:'Toggle organization status?',text:'Update active state for <?= e($org['name']) ?>.',confirmText:'Confirm'}, ()=>MeetMind.toast('Updated <?= e($org['name']) ?> status','success'))">
                                    <?= $org['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </div>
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
            <form onsubmit="event.preventDefault(); bootstrap.Modal.getInstance(document.getElementById('saCreateOrgModal')).hide(); MeetMind.toast('Organization created!','success');">
                <div class="modal-body d-grid gap-3">
                    <div><label class="mm-label">Organization Name</label><input type="text" class="mm-input" required></div>
                    <div><label class="mm-label">Owner Email</label><input type="email" class="mm-input" required></div>
                    <div><label class="mm-label">Subscription Plan</label><select class="mm-select"><option>Starter</option><option>Business Pro</option><option selected>Enterprise</option></select></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-mm-primary">Create</button></div>
            </form>
        </div>
    </div>
</div>
