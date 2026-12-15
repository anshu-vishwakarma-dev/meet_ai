<div class="mb-4">
    <h2 style="font-size:22px;">AI Usage Management</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Monitor Gemini API requests, token consumption, transcription minutes, and error rates</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Total AI Requests</div><div class="mm-stat-value">1.42M</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Token Usage</div><div class="mm-stat-value">84.6M</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Transcription Hours</div><div class="mm-stat-value">19,420h</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">API Error Rate</div><div class="mm-stat-value text-success">0.08%</div></div></div>
</div>

<div class="mm-card">
    <div class="mm-card-header"><h5 style="font-size:15.5px;">Organization-Wise AI Usage</h5></div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Plan</th><th>Tokens Used</th><th>Processing Status</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['plan']) ?></td>
                        <td><?= e($org['ai_tokens']) ?></td>
                        <td><span class="mm-badge mm-badge-success">Healthy · 4.8s avg</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
