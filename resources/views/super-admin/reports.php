<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-size:22px;">Platform Reports</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Cohort retention, ARR velocity, and LiveKit media cluster health</p>
    </div>
    <button type="button" class="btn-mm-primary" onclick="window.print()">Export PDF</button>
</div>
<div class="mm-card p-4">
    <h6 class="mb-3">Platform Meeting Volume vs Active Tenants</h6>
    <div style="height:280px;"><canvas id="saReportsChart"></canvas></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    new Chart(document.getElementById('saReportsChart'), {
        type: 'bar',
        data: { labels: ['Q1','Q2','Q3','Q4'], datasets: [{ label: 'Total Meetings (K)', data: [22,31,44,51], backgroundColor: '#5146E5', borderRadius: 6 }] },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
