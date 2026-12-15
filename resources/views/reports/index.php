<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Reports & Analytics</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Track meeting cadence, team participation, task velocity, and AI intelligence usage</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-mm-secondary" onclick="exportReportsCsv()"><i data-lucide="file-spreadsheet" style="width:15px;height:15px;"></i> Export CSV</button>
        <button type="button" class="btn-mm-primary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> Export PDF</button>
    </div>
</div>

<!-- Filters -->
<div class="mm-card p-3 mb-4 d-flex flex-wrap gap-2 align-items-center">
    <select class="mm-select" style="max-width:170px;" onchange="MeetMind.toast('Filtered analytics by date range','primary')">
        <option>Last 30 Days</option>
        <option>Last 90 Days</option>
        <option>Quarter to Date</option>
    </select>
    <select class="mm-select" style="max-width:170px;" onchange="MeetMind.toast('Filtered analytics by department','primary')">
        <option>All Departments</option>
        <option>Product</option>
        <option>Engineering</option>
        <option>Design</option>
        <option>Growth</option>
    </select>
    <select class="mm-select" style="max-width:170px;" onchange="MeetMind.toast('Filtered analytics by host','primary')">
        <option>All Hosts</option>
        <?php foreach ($team as $mb): ?><option><?= e($mb['name']) ?></option><?php endforeach; ?>
    </select>
</div>

<!-- 6 Analytics Cards -->
<div class="row g-3 mb-4">
    <?php
    $kpis = [
        ['Total Meetings', '128', 'video', '#5146E5'],
        ['Total Meeting Hours', '84.5 hrs', 'clock', '#0EA5E9'],
        ['Avg Duration', '39 min', 'timer', '#8B5CF6'],
        ['Total Participants', '542', 'users', '#16A34A'],
        ['Completed Tasks', '74', 'check-circle-2', '#16A34A'],
        ['Pending Tasks', '18', 'alert-circle', '#F59E0B'],
    ];
    foreach ($kpis as [$label, $val, $icon, $color]):
    ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="mm-stat-card h-100">
                <span class="mm-stat-icon" style="width:34px;height:34px;background:<?= $color ?>18;color:<?= $color ?>;">
                    <i data-lucide="<?= $icon ?>" style="width:16px;height:16px;"></i>
                </span>
                <div style="font-size:12px;color:var(--mm-text-secondary);font-weight:600;"><?= $label ?></div>
                <div style="font-family:Manrope,sans-serif;font-size:21px;font-weight:800;"><?= $val ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- 6 Charts -->
<div class="row g-4">
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Meetings Per Week</h6><div style="height:240px;"><canvas id="chMeetingsWeek"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Meeting Duration Trends (Minutes)</h6><div style="height:240px;"><canvas id="chDurationTrend"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Team Participation by Department</h6><div style="height:240px;"><canvas id="chParticipation"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Meeting Attendance Rate (%)</h6><div style="height:240px;"><canvas id="chAttendance"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">Task Completion Rate</h6><div style="height:240px;"><canvas id="chTaskRate"></canvas></div></div></div>
    <div class="col-lg-6"><div class="mm-card p-3"><h6 class="mb-3">AI Usage (Summaries & Transcripts)</h6><div style="height:240px;"><canvas id="chAiUsage"></canvas></div></div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    const opts = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } };
    new Chart(document.getElementById('chMeetingsWeek'), { type: 'bar', data: { labels: ['W1','W2','W3','W4','W5','W6'], datasets: [{ label: 'Meetings', data: [24,31,28,35,32,38], backgroundColor: '#5146E5', borderRadius: 6 }] }, options: opts });
    new Chart(document.getElementById('chDurationTrend'), { type: 'line', data: { labels: ['W1','W2','W3','W4','W5','W6'], datasets: [{ label: 'Avg Mins', data: [46,44,41,40,38,39], borderColor: '#0EA5E9', tension: 0.35, fill: false }] }, options: opts });
    new Chart(document.getElementById('chParticipation'), { type: 'doughnut', data: { labels: ['Engineering','Product','Design','Growth','Sales'], datasets: [{ data: [34,24,16,14,12], backgroundColor: ['#5146E5','#8B5CF6','#0EA5E9','#16A34A','#F59E0B'] }] }, options: opts });
    new Chart(document.getElementById('chAttendance'), { type: 'line', data: { labels: ['Mon','Tue','Wed','Thu','Fri'], datasets: [{ label: 'Attendance %', data: [94,96,91,95,89], borderColor: '#16A34A', tension: 0.3 }] }, options: opts });
    new Chart(document.getElementById('chTaskRate'), { type: 'bar', data: { labels: ['Completed','In Progress','Review','To Do'], datasets: [{ label: 'Tasks', data: [74,9,4,5], backgroundColor: ['#16A34A','#5146E5','#8B5CF6','#F59E0B'], borderRadius: 6 }] }, options: opts });
    new Chart(document.getElementById('chAiUsage'), { type: 'bar', data: { labels: ['Summaries','Transcripts','AI Q&A','Action Items'], datasets: [{ label: 'Requests', data: [119,124,280,96], backgroundColor: '#8B5CF6', borderRadius: 6 }] }, options: opts });
});
function exportReportsCsv() {
    const csv = "Metric,Value\nTotal Meetings,128\nTotal Meeting Hours,84.5\nAvg Duration,39 min\nTotal Participants,542\nCompleted Tasks,74\nPending Tasks,18\n";
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'MeetMind-Analytics-Report.csv';
    a.click();
    MeetMind.toast('Analytics report exported to CSV', 'success');
}
</script>
