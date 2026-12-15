<?php $st = $admin['stats']; ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Super Admin Dashboard</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Global SaaS telemetry across all organizations, subscriptions, and AI workers</p>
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
        ['Monthly Revenue', $st['mrr'], 'dollar-sign', '#16A34A'],
        ['AI API Usage', $st['ai_requests'], 'sparkles', '#8B5CF6'],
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

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="mm-card p-3 h-100">
            <h6 class="mb-3">Monthly Recurring Revenue (MRR Growth)</h6>
            <div style="height:240px;"><canvas id="saMrrChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="mm-card p-3 h-100">
            <h6 class="mb-3">Platform AI Requests (Millions)</h6>
            <div style="height:240px;"><canvas id="saAiChart"></canvas></div>
        </div>
    </div>
</div>

<div class="mm-card">
    <div class="mm-card-header">
        <h5 style="font-size:15.5px;">Top Organizations</h5>
        <a href="<?= e(url('/admin/organizations')) ?>" class="btn-mm-secondary btn-sm">View All</a>
    </div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Organization</th><th>Owner</th><th>Plan</th><th>Users</th><th>AI Tokens</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($admin['organizations'] as $org): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($org['name']) ?></td>
                        <td><?= e($org['owner']) ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($org['plan']) ?></span></td>
                        <td><?= (int) $org['users'] ?></td>
                        <td><?= e($org['ai_tokens']) ?></td>
                        <td><span class="mm-badge <?= $org['status'] === 'Active' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($org['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    new Chart(document.getElementById('saMrrChart'), {
        type: 'line',
        data: { labels: ['Jul','Aug','Sep','Oct','Nov','Dec'], datasets: [{ label: 'MRR ($)', data: [52400,59100,64800,71200,78500,84920], borderColor: '#5146E5', tension: 0.35, fill: false }] },
        options: { responsive: true, maintainAspectRatio: false }
    });
    new Chart(document.getElementById('saAiChart'), {
        type: 'bar',
        data: { labels: ['Summaries','Transcripts','AI Search','Action Items'], datasets: [{ label: 'Requests (K)', data: [510,480,240,190], backgroundColor: '#8B5CF6', borderRadius: 6 }] },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
