<div class="mb-4">
    <h2 style="font-size:22px;">Platform Users</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Directory of all registered users across tenant organizations</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>User</th><th>Organization</th><th>Role</th><th>Department</th><th>Status</th><th>Last Active</th></tr></thead>
            <tbody>
                <?php foreach ($team as $u): ?>
                    <tr>
                        <td><div class="fw-semibold"><?= e($u['name']) ?></div><div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($u['email']) ?></div></td>
                        <td><?= e($u['organization_name']) ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($u['role']) ?></span></td>
                        <td><?= e($u['department'] ?: '—') ?></td>
                        <td><span class="mm-badge <?= $u['status'] === 'Active' ? 'mm-badge-success' : 'mm-badge-warning' ?>"><?= e($u['status']) ?></span></td>
                        <td><?= e($u['last_active_at'] ? time_ago($u['last_active_at']) : 'Pending') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
