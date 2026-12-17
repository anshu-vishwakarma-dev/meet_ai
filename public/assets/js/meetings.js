window.openEditMeetingModal = (id, title) => {
    document.getElementById('editMeetingId').value = id;
    document.getElementById('editMeetingTitle').value = title;
    new bootstrap.Modal(document.getElementById('mmEditMeetingModal')).show();
};

window.saveEditedMeeting = async () => {
    const id = document.getElementById('editMeetingId').value;
    const title = document.getElementById('editMeetingTitle').value.trim();
    const duration = document.getElementById('editMeetingDuration').value;
    try {
        await MeetMind.api(`${window.MM_BASE || ''}/meetings/update`, { id, title, duration });
        location.reload();
    } catch (e) {
        MeetMind.toast(e.message, 'danger');
    }
};

window.cancelMeeting = (id) => {
    MeetMind.confirmAction({ title: 'Cancel this meeting?', text: 'Status will update to Cancelled in MySQL.', confirmText: 'Cancel Meeting' }, async () => {
        try {
            await MeetMind.api(`${window.MM_BASE || ''}/meetings/cancel`, { id });
            location.reload();
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    });
};

window.deleteMeeting = (id) => {
    MeetMind.confirmAction({ title: 'Delete meeting permanently?', text: 'This removes the meeting from MySQL.', confirmText: 'Delete' }, async () => {
        try {
            await MeetMind.api(`${window.MM_BASE || ''}/meetings/delete`, { id });
            location.reload();
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    if (window.flatpickr) {
        flatpickr('.js-flatpickr-date', { dateFormat: 'Y-m-d' });
        flatpickr('.js-flatpickr-time', { enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true });
    }

    const tabs = document.querySelectorAll('#mmMeetingTabs .mm-tab-btn');
    const searchInput = document.getElementById('mmMeetingSearch');
    const deptFilter = document.getElementById('mmMeetingDeptFilter');
    const sortSelect = document.getElementById('mmMeetingSort');
    const tbody = document.querySelector('#mmMeetingsTable tbody');
    const emptyBox = document.getElementById('mmMeetingsEmpty');
    const countEl = document.getElementById('mmMeetingCount');

    if (!tbody) return;

    let currentTab = document.querySelector('#mmMeetingTabs .mm-tab-btn.active')?.dataset.tab || 'all';

    function filterAndSort() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        const dept = deptFilter?.value || '';
        const rows = Array.from(tbody.querySelectorAll('.mm-meeting-row'));

        const sortMode = sortSelect?.value || 'newest';
        rows.sort((a, b) => {
            if (sortMode === 'participants') {
                return Number(b.dataset.participants) - Number(a.dataset.participants);
            }
            if (sortMode === 'oldest') {
                return a.dataset.date.localeCompare(b.dataset.date);
            }
            return b.dataset.date.localeCompare(a.dataset.date);
        });
        rows.forEach(r => tbody.appendChild(r));

        let visible = 0;
        rows.forEach(row => {
            const matchTab = currentTab === 'all' || row.dataset.status === currentTab;
            const matchDept = !dept || row.dataset.dept === dept;
            const matchQuery = !query || row.dataset.search.includes(query);
            const show = matchTab && matchDept && matchQuery;
            row.classList.toggle('d-none', !show);
            if (show) visible++;
        });

        if (countEl) countEl.textContent = String(visible);
        emptyBox?.classList.toggle('d-none', visible > 0);
    }

    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            currentTab = btn.dataset.tab;
            filterAndSort();
        });
    });

    searchInput?.addEventListener('input', filterAndSort);
    deptFilter?.addEventListener('change', filterAndSort);
    sortSelect?.addEventListener('change', filterAndSort);
    filterAndSort();
});
