<div class="mb-4">
    <h2 style="font-size:22px;">AI Usage Management</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Monitor Gemini AI token consumption across all tenant organizations</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Total Tokens Consumed</div><div class="mm-stat-value"><?= e($admin['stats']['ai_tokens']) ?></div></div></div>
    <div class="col-sm-6 col-xl-4"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Active Organizations</div><div class="mm-stat-value"><?= e($admin['stats']['subscriptions']) ?></div></div></div>
    <div class="col-sm-6 col-xl-4"><div class="mm-stat-card"><div style="font-size:12px;color:var(--mm-text-secondary);">Model Configured</div><div class="mm-stat-value" style="font-size:18px;"><?= e($admin['settings']['gemini_model'] ?? 'gemini-2.5-flash') ?></div></div></div>
</div>

<div class="mm-card">
    <div class="mm-card-header"><h5 style="font-size:15.5px;">Organization-Wise AI Usage</h5></div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Plan</th><th>Tokens Used</th><th>Token Limit</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['plan_name'] ?: 'Starter') ?></td>
                        <td><?= number_format((int) $org['ai_tokens_used']) ?></td>
                        <td><?= number_format((int) ($org['ai_token_limit'] ?? 250000)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
