<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Reports & Analytics</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Live metrics calculated from your MySQL workspace records</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-mm-secondary" onclick="exportReportsCsv()"><i data-lucide="file-spreadsheet" style="width:15px;height:15px;"></i> Export CSV</button>
        <button type="button" class="btn-mm-primary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> Export PDF</button>
    </div>
</div>

<!-- 6 Live Analytics Cards -->
<div class="row g-3 mb-4">
    <?php
    $kpiCards = [
        ['Total Meetings', (string) $kpis['total_meetings'], 'video', '#5146E5'],
        ['Total Meeting Hours', $kpis['total_hours'] . ' hrs', 'clock', '#0EA5E9'],
        ['Avg Duration', $kpis['avg_duration'] . ' min', 'timer', '#8B5CF6'],
        ['Total Participants', (string) $kpis['total_participants'], 'users', '#16A34A'],
        ['Completed Tasks', (string) $kpis['completed_tasks'], 'check-circle-2', '#16A34A'],
        ['Pending Tasks', (string) $kpis['pending_tasks'], 'alert-circle', '#F59E0B'],
    ];
    foreach ($kpiCards as [$label, $val, $icon, $color]):
    ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="mm-stat-card h-100">
                <span class="mm-stat-icon" style="width:34px;height:34px;background:<?= $color ?>18;color:<?= $color ?>;">
                    <i data-lucide="<?= $icon ?>" style="width:16px;height:16px;"></i>
                </span>
                <div style="font-size:12px;color:var(--mm-text-secondary);font-weight:600;"><?= $label ?></div>
                <div style="font-family:Manrope,sans-serif;font-size:21px;font-weight:800;"><?= e($val) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Charts fed by MySQL data -->
<div class="row g-4">
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Meetings by Department</h6><div style="height:240px;"><canvas id="chParticipation"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Task Completion Breakdown</h6><div style="height:240px;"><canvas id="chTaskRate"></canvas></div></div></div>
    <div class="col-lg-12"><div class="mm-card p-3"><h6 class="mb-3">AI Intelligence Usage (Summaries, Transcripts, Tasks)</h6><div style="height:240px;"><canvas id="chAiUsage"></canvas></div></div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    const opts = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } };
    new Chart(document.getElementById('chParticipation'), {
        type: 'doughnut',
        data: { labels: <?= json_encode($charts['dept_labels']) ?>, datasets: [{ data: <?= json_encode($charts['dept_values']) ?>, backgroundColor: ['#5146E5','#8B5CF6','#0EA5E9','#16A34A','#F59E0B'] }] },
        options: opts
    });
    new Chart(document.getElementById('chTaskRate'), {
        type: 'bar',
        data: { labels: ['Completed','In Progress','Review','To Do'], datasets: [{ label: 'Tasks', data: <?= json_encode($charts['task_values']) ?>, backgroundColor: ['#16A34A','#5146E5','#8B5CF6','#F59E0B'], borderRadius: 6 }] },
        options: opts
    });
    new Chart(document.getElementById('chAiUsage'), {
        type: 'bar',
        data: { labels: ['AI Summaries','Transcript Lines','Action Items'], datasets: [{ label: 'Count in MySQL', data: <?= json_encode($charts['ai_values']) ?>, backgroundColor: '#8B5CF6', borderRadius: 6 }] },
        options: opts
    });
});
function exportReportsCsv() {
    const csv = "Metric,Value\nTotal Meetings,<?= (int) $kpis['total_meetings'] ?>\nTotal Meeting Hours,<?= e((string) $kpis['total_hours']) ?>\nAvg Duration,<?= (int) $kpis['avg_duration'] ?> min\nTotal Participants,<?= (int) $kpis['total_participants'] ?>\nCompleted Tasks,<?= (int) $kpis['completed_tasks'] ?>\nPending Tasks,<?= (int) $kpis['pending_tasks'] ?>\n";
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'MeetMind-Analytics-Report.csv';
    a.click();
    MeetMind.toast('Analytics report exported to CSV', 'success');
}
</script>
