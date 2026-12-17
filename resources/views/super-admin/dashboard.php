<?php $st = $admin['stats']; ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Super Admin Dashboard</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live global telemetry across all organizations, subscriptions, and AI usage</p>
    </div>
    <a href="<?= e(url('/admin/organizations')) ?>" class="btn-mm-primary">Manage Organizations</a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Total Organizations', $st['organizations'], 'building-2', '#5146E5'],
        ['Total Users', $st['users'], 'users', '#0EA5E9'],
        ['Total Meetings', $st['meetings'], 'video', '#16A34A'],
        ['Active Subscriptions', $st['subscriptions'], 'layers', '#8B5CF6'],
        ['Collected Revenue', $st['mrr'], 'dollar-sign', '#16A34A'],
        ['AI Tokens Used', $st['ai_tokens'], 'sparkles', '#8B5CF6'],
    ];
    foreach ($cards as [$lbl, $val, $ico, $col]):
    ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="mm-stat-card h-100">
                <span class="mm-stat-icon" style="width:34px;height:34px;background:<?= $col ?>18;color:<?= $col ?>;">
                    <i data-lucide="<?= $ico ?>" style="width:16px;height:16px;"></i>
                </span>
                <div style="font-size:12px;color:var(--mm-text-secondary);font-weight:600;"><?= $lbl ?></div>
                <div style="font-family:Manrope,sans-serif;font-size:20px;font-weight:800;"><?= e($val) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="mm-card">
    <div class="mm-card-header">
        <h5 style="font-size:15.5px;">Organizations Overview</h5>
        <a href="<?= e(url('/admin/organizations')) ?>" class="btn-mm-secondary btn-sm">View All</a>
    </div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Owner</th><th>Plan</th><th>Users</th><th>AI Tokens</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['owner_name'] ?: '—') ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($org['plan_name'] ?: 'Starter') ?></span></td>
                        <td><?= (int) $org['user_count'] ?></td>
                        <td><?= number_format((int) $org['ai_tokens_used']) ?></td>
                        <td><span class="mm-badge <?= $org['status'] === 'Active' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($org['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
