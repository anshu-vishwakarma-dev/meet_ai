document.addEventListener('DOMContentLoaded', () => {
    // Dynamic time-based greeting
    const greetingEl = document.getElementById('mmGreetingHeading');
    if (greetingEl) {
        const hour = new Date().getHours();
        const prefix = hour < 12 ? 'Good Morning' : hour < 17 ? 'Good Afternoon' : 'Good Evening';
        const namePart = greetingEl.textContent.split(',')[1] || '';
        greetingEl.textContent = `${prefix},${namePart}`;
    }

    // Skeleton preview toggle
    const skelBtn = document.getElementById('mmToggleSkeletonBtn');
    const skelBox = document.getElementById('mmDashboardSkeleton');
    const realStats = document.getElementById('mmDashboardRealStats');
    skelBtn?.addEventListener('click', () => {
        const showingSkel = !skelBox.classList.contains('d-none');
        skelBox.classList.toggle('d-none', showingSkel);
        realStats.classList.toggle('d-none', !showingSkel);
        MeetMind.toast(showingSkel ? 'Restored live dashboard cards' : 'Showing skeleton loader state', 'primary');
    });

    // Weekly cadence chart
    const canvas = document.getElementById('mmDashboardWeeklyChart');
    if (canvas && window.Chart) {
        const meetingsData = JSON.parse(canvas.dataset.meetings || '[0,0,0,0,0,0,0]');
        const summariesData = JSON.parse(canvas.dataset.summaries || '[0,0,0,0,0,0,0]');
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    {
                        label: 'Meetings',
                        data: meetingsData,
                        backgroundColor: '#5146E5',
                        borderRadius: 6,
                        barPercentage: 0.55,
                    },
                    {
                        label: 'AI Summaries',
                        data: summariesData,
                        backgroundColor: '#8B5CF6',
                        borderRadius: 6,
                        barPercentage: 0.55,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.16)' } },
                },
            },
        });
    }
});
