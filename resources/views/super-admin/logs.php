<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">System Logs</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live MySQL audit trail for logins, failed attempts, meeting events, and admin actions</p>
    </div>
    <select class="mm-select" style="max-width:220px;" onchange="document.querySelectorAll('.log-row').forEach(r=>r.classList.toggle('d-none', this.value && r.dataset.cat!==this.value))">
        <option value="">All Log Categories</option>
        <option>Login Log</option>
        <option>Failed Login</option>
        <option>Meeting Event</option>
        <option>Meeting Created</option>
        <option>AI Summary Generated</option>
        <option>Admin Activity</option>
    </select>
</div>

<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Timestamp</th><th>Category</th><th>Actor</th><th>Detail</th><th>Level</th></tr></thead>
            <tbody>
                <?php foreach ($admin['logs'] as $lg): ?>
                    <?php $lvl = $lg['level'] === 'Success' ? 'mm-badge-success' : ($lg['level'] === 'Warning' ? 'mm-badge-warning' : 'mm-badge-neutral'); ?>
                    <tr class="log-row" data-cat="<?= e($lg['category']) ?>">
                        <td style="white-space:nowrap;font-size:12.5px;color:var(--mm-text-secondary);"><?= e($lg['created_at']) ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($lg['category']) ?></span></td>
                        <td class="fw-semibold"><?= e($lg['actor']) ?></td>
                        <td><?= e($lg['detail']) ?></td>
                        <td><span class="mm-badge <?= $lvl ?>"><?= e($lg['level']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
