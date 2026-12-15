<div class="mb-4">
    <h2 style="font-size:22px;">Global Meetings Monitor</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live and recent rooms across all tenant organizations</p>
</div>
<div class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead><tr><th>Room ID</th><th>Title</th><th>Organization</th><th>Host</th><th>Participants</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($meetings as $m): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($m['id']) ?></td>
                        <td><?= e($m['title']) ?></td>
                        <td>Acme Labs Inc.</td>
                        <td><?= e($m['host']) ?></td>
                        <td><?= (int) $m['participant_count'] ?></td>
                        <td><span class="mm-badge <?= $m['status'] === 'In Progress' ? 'mm-badge-success' : 'mm-badge-primary' ?>"><?= e($m['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
