<div class="mb-4">
    <h2 style="font-size:22px;">Payments & Invoices</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Platform billing events and settlement history</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Invoice</th><th>Organization</th><th>Plan</th><th>Amount</th><th>Date</th><th>Method</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($admin['payments'] as $pay): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($pay['invoice_number']) ?></td>
                        <td><?= e($pay['organization_name']) ?></td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($pay['plan_name']) ?></span></td>
                        <td class="fw-semibold">$<?= number_format((float) $pay['amount'], 2) ?></td>
                        <td><?= e($pay['paid_at']) ?></td>
                        <td><?= e($pay['payment_method']) ?></td>
                        <td><span class="mm-badge <?= $pay['status'] === 'Paid' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($pay['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
