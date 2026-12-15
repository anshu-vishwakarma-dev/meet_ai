<div class="mb-4">
    <h2 style="font-size:22px;">Storage Usage</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Encrypted recording, transcript, and document storage consumption across organizations</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Plan</th><th>Storage Consumed</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['plan']) ?></td>
                        <td><?= e($org['storage']) ?></td>
                        <td><span class="mm-badge mm-badge-primary">Encrypted S3/Local</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
