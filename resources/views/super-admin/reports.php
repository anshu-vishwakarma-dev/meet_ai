<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-size:22px;">Platform Reports</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Tenant growth and meeting volume calculated from MySQL</p>
    </div>
    <button type="button" class="btn-mm-primary" onclick="window.print()">Export PDF</button>
</div>
<div class="mm-card p-4">
    <h6 class="mb-3">Users & Meetings by Organization</h6>
    <div style="height:280px;"><canvas id="saReportsChart"></canvas></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    const labels = <?= json_encode(array_column($admin['organizations'], 'name')) ?>;
    const users = <?= json_encode(array_map(fn($o) => (int) $o['user_count'], $admin['organizations'])) ?>;
    const meetings = <?= json_encode(array_map(fn($o) => (int) $o['meeting_count'], $admin['organizations'])) ?>;
    new Chart(document.getElementById('saReportsChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Users', data: users, backgroundColor: '#5146E5', borderRadius: 6 },
                { label: 'Meetings', data: meetings, backgroundColor: '#8B5CF6', borderRadius: 6 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
