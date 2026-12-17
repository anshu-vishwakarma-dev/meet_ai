<?php
$user = current_user();
$storageLimitMb = max(1, ((int) ($user['storage_limit_gb'] ?? 100)) * 1024);
$storagePct = min(100, round((((float) ($user['storage_used_mb'] ?? 0)) / $storageLimitMb) * 100, 1));
$tokenLimit = max(1, (int) ($user['ai_token_limit'] ?? 2000000));
$tokenPct = min(100, round((((int) ($user['ai_tokens_used'] ?? 0)) / $tokenLimit) * 100, 1));
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Subscription & Billing</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live workspace plan, seat usage, and MySQL invoice history</p>
    </div>
    <span class="mm-badge mm-badge-primary">Current Plan: <?= e($user['plan_name'] ?? 'Enterprise') ?></span>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="mm-card p-4 h-100">
            <h5 class="mb-3" style="font-size:15.5px;">Live Usage Meters</h5>
            <div class="d-grid gap-3">
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>Active Seats</span><strong><?= (int) $seatCount ?> / <?= (int) ($user['participants_limit'] ?? 100) ?></strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar" style="width:<?= min(100, $seatCount * 5) ?>%;background:var(--mm-primary);"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>Recording Storage</span><strong><?= round(((float) ($user['storage_used_mb'] ?? 0)) / 1024, 2) ?> GB / <?= (int) ($user['storage_limit_gb'] ?? 100) ?> GB</strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar bg-success" style="width:<?= $storagePct ?>%;"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:13px;"><span>AI Intelligence Tokens</span><strong><?= number_format((int) ($user['ai_tokens_used'] ?? 0)) ?> / <?= number_format($tokenLimit) ?></strong></div>
                    <div class="progress" style="height:8px;"><div class="progress-bar" style="width:<?= $tokenPct ?>%;background:var(--mm-ai);"></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mm-card p-4 h-100">
            <h5 class="mb-3" style="font-size:15.5px;">Switch Plan</h5>
            <form method="POST" action="<?= e(url('/subscription/change')) ?>" class="d-grid gap-2">
                <?= csrf_field() ?>
                <select name="plan_id" class="mm-select">
                    <?php foreach ($plans as $pl): ?>
                        <option value="<?= (int) $pl['id'] ?>" <?= (int) ($user['plan_id'] ?? 0) === (int) $pl['id'] ? 'selected' : '' ?>>
                            <?= e($pl['name']) ?> ($<?= number_format((float) $pl['price_monthly'], 2) ?>/mo · <?= (int) $pl['storage_limit_gb'] ?> GB)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-mm-primary mt-2">Update Subscription Plan</button>
            </form>
        </div>
    </div>
</div>

<div class="mm-card">
    <div class="mm-card-header"><h5 style="font-size:15.5px;">Billing Invoices</h5></div>
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Invoice</th><th>Plan</th><th>Date</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($inv['invoice_number']) ?></td>
                        <td><?= e($inv['plan_name']) ?></td>
                        <td><?= e($inv['paid_at']) ?></td>
                        <td>$<?= number_format((float) $inv['amount'], 2) ?></td>
                        <td><?= e($inv['payment_method']) ?></td>
                        <td><span class="mm-badge <?= $inv['status'] === 'Paid' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($inv['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($invoices)): ?>
                    <tr><td colspan="6" class="text-center py-4" style="color:var(--mm-text-secondary);">No invoices recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
