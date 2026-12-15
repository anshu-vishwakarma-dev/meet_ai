<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Subscription & Billing</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Manage your workspace plan, AI quotas, and billing history</p>
    </div>
    <span class="mm-badge mm-badge-primary">Current Plan: Enterprise</span>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="mm-card p-4 h-100">
            <h5 class="mb-3" style="font-size:15.5px;">Usage Meters</h5>
            <div class="d-grid gap-3">
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>Active Seats</span><strong>64 / 100</strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar" style="width:64%;background:var(--mm-primary);"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>Recording Storage</span><strong>42.8 GB / 500 GB</strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar bg-success" style="width:12%;"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>AI Intelligence Tokens</span><strong>2.4M / 10M</strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar" style="width:24%;background:var(--mm-ai);"></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mm-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h5 class="mb-1" style="font-size:15.5px;">Enterprise Plan — $149/mo base + seats</h5>
                <p style="font-size:13px;color:var(--mm-text-secondary);">Next billing date: January 1, 2027 · Payment method: ACH Direct</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn-mm-primary" onclick="MeetMind.toast('Billing portal opened','primary')">Manage Payment Method</button>
                <button type="button" class="btn-mm-secondary" onclick="MeetMind.toast('Plan comparison refreshed','primary')">Compare Plans</button>
            </div>
        </div>
    </div>
</div>

<div class="mm-card">
    <div class="mm-card-header"><h5 style="font-size:15.5px;">Recent Invoices</h5></div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Invoice</th><th>Date</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($inv['invoice']) ?></td>
                        <td><?= e($inv['date']) ?></td>
                        <td><?= e($inv['amount']) ?></td>
                        <td><?= e($inv['method']) ?></td>
                        <td><span class="mm-badge <?= $inv['status'] === 'Paid' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($inv['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
