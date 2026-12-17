<div class="mb-4">
    <h2 style="font-size:22px;">Global Meetings Monitor</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live and scheduled rooms across all tenant organizations</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Room Code</th><th>Title</th><th>Organization</th><th>Host</th><th>Date</th><th>Participants</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($meetings as $m): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($m['meeting_code']) ?></td>
                        <td><?= e($m['title']) ?></td>
                        <td><?= e($m['organization_name']) ?></td>
                        <td><?= e($m['host_name']) ?></td>
                        <td><?= e($m['meeting_date']) ?></td>
                        <td><?= (int) $m['participant_count'] ?></td>
                        <td><span class="mm-badge <?= $m['status'] === 'In Progress' ? 'mm-badge-success' : 'mm-badge-primary' ?>"><?= e($m['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
