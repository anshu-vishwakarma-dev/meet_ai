<div class="mb-4">
    <h2 style="font-size:22px;">Storage Usage</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Recording, transcript, and document storage consumption across organizations</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Plan</th><th>Used Storage</th><th>Plan Quota</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['plan_name'] ?: 'Starter') ?></td>
                        <td><?= round(((float) $org['storage_used_mb']) / 1024, 2) ?> GB</td>
                        <td><?= (int) ($org['storage_limit_gb'] ?? 20) ?> GB</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
