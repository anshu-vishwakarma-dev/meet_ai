window.CalendarUI = (() => {
    let meetings = [];
    let todayStr = '';
    let anchorDate = new Date();
    let currentView = 'month';
    let draggedCode = null;
    let activePopupMeeting = null;

    const HOURS = Array.from({ length: 13 }, (_, i) => i + 8); // 08:00 to 20:00

    function pad(n) { return String(n).padStart(2, '0'); }
    function toDateStr(d) { return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`; }
    function parseDate(str) {
        const [y, m, d] = str.split('-').map(Number);
        return new Date(y, m - 1, d);
    }

    function statusColors(status) {
        switch (status) {
            case 'In Progress': return 'background:rgba(22,163,74,0.14);color:#16A34A;';
            case 'Upcoming': return 'background:rgba(81,70,229,0.13);color:#5146E5;';
            case 'Completed': return 'background:rgba(100,116,139,0.15);color:#64748B;';
            default: return 'background:rgba(239,68,68,0.14);color:#EF4444;';
        }
    }

    function getFilteredMeetings() {
        const q = (document.getElementById('calSearchInput')?.value || '').trim().toLowerCase();
        const dept = document.getElementById('calDeptFilter')?.value || '';
        const st = document.getElementById('calStatusFilter')?.value || '';
        return meetings.filter(m => {
            const matchQ = !q || (m.title + ' ' + m.host + ' ' + m.id).toLowerCase().includes(q);
            const matchD = !dept || m.department === dept;
            const matchS = !st || m.status === st;
            return matchQ && matchD && matchS;
        });
    }

    function getMondayOfWeek(d) {
        const copy = new Date(d.getFullYear(), d.getMonth(), d.getDate());
        const day = copy.getDay(); // 0=Sun..6=Sat
        const diff = day === 0 ? -6 : 1 - day;
        copy.setDate(copy.getDate() + diff);
        return copy;
    }

    function updatePeriodLabel() {
        const lbl = document.getElementById('calPeriodLabel');
        if (!lbl) return;
        if (currentView === 'month') {
            lbl.textContent = anchorDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        } else if (currentView === 'week') {
            const mon = getMondayOfWeek(anchorDate);
            const sun = new Date(mon);
            sun.setDate(mon.getDate() + 6);
            lbl.textContent = `${mon.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })} – ${sun.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`;
        } else {
            lbl.textContent = anchorDate.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
        }
    }

    function renderEventPill(m) {
        return `<div class="mm-cal-event"
                     draggable="true"
                     ondragstart="CalendarUI.onDragStart(event, '${m.id}')"
                     onclick="event.stopPropagation(); CalendarUI.openPopup('${m.id}')"
                     style="${statusColors(m.status)}"
                     title="${m.time} · ${m.title}">
                    ${m.time} · ${m.title.replace(/</g, '&lt;')}
                </div>`;
    }

    function renderMonthView(list) {
        const grid = document.getElementById('calMonthGrid');
        if (!grid) return;

        const year = anchorDate.getFullYear();
        const month = anchorDate.getMonth();
        const firstDay = new Date(year, month, 1);
        const startDow = (firstDay.getDay() + 6) % 7; // 0=Mon..6=Sun
        const startCell = new Date(year, month, 1 - startDow);

        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const totalCells = Math.ceil((startDow + daysInMonth) / 7) * 7;

        const byDate = {};
        list.forEach(m => { (byDate[m.date] ||= []).push(m); });

        let html = '';
        for (let i = 0; i < totalCells; i++) {
            const cellDate = new Date(startCell.getFullYear(), startCell.getMonth(), startCell.getDate() + i);
            const dateStr = toDateStr(cellDate);
            const isOutside = cellDate.getMonth() !== month;
            const isToday = dateStr === todayStr;
            const dayEvents = byDate[dateStr] || [];

            html += `
            <div class="mm-cal-cell ${isOutside ? 'is-outside' : ''} ${isToday ? 'is-today' : ''}"
                 data-date="${dateStr}"
                 ondragover="CalendarUI.onDragOver(event)"
                 ondragleave="CalendarUI.onDragLeave(event)"
                 ondrop="CalendarUI.onDrop(event, '${dateStr}', null)">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="mm-cal-day-num ${isToday ? 'today' : ''}">${cellDate.getDate()}</span>
                    <button type="button" class="mm-cal-add-btn" onclick="CalendarUI.openCreateModal('${dateStr}', '10:00')" title="Schedule on ${dateStr}">
                        <i data-lucide="plus" style="width:14px;height:14px;"></i>
                    </button>
                </div>
                ${dayEvents.map(renderEventPill).join('')}
            </div>`;
        }
        grid.innerHTML = html;
        if (window.lucide) lucide.createIcons({ nodes: [grid] });
    }

    function renderWeekView(list) {
        const container = document.getElementById('calWeekGrid');
        if (!container) return;
        const mon = getMondayOfWeek(anchorDate);
        const weekDays = Array.from({ length: 7 }, (_, i) => {
            const d = new Date(mon.getFullYear(), mon.getMonth(), mon.getDate() + i);
            return { dateStr: toDateStr(d), label: d.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric' }), isToday: toDateStr(d) === todayStr };
        });

        let html = '<div class="mm-cal-time-grid">';
        html += '<div class="mm-cal-time-label" style="border-top:none;">Time</div>';
        weekDays.forEach(wd => {
            html += `<div class="py-2 px-2 text-center fw-semibold border-bottom border-end" style="border-color:var(--mm-border) !important;background:${wd.isToday ? 'var(--mm-primary-soft)' : 'var(--mm-surface-subtle)'};font-size:12.5px;">${wd.label}</div>`;
        });

        HOURS.forEach(hr => {
            const hrStr = `${pad(hr)}:00`;
            html += `<div class="mm-cal-time-label">${hrStr}</div>`;
            weekDays.forEach(wd => {
                const slotEvents = list.filter(m => m.date === wd.dateStr && parseInt(m.time.slice(0, 2), 10) === hr);
                html += `<div class="mm-cal-time-slot"
                              onclick="CalendarUI.openCreateModal('${wd.dateStr}', '${hrStr}')"
                              ondragover="CalendarUI.onDragOver(event)"
                              ondragleave="CalendarUI.onDragLeave(event)"
                              ondrop="CalendarUI.onDrop(event, '${wd.dateStr}', '${hrStr}')">
                            ${slotEvents.map(renderEventPill).join('')}
                         </div>`;
            });
        });
        html += '</div>';
        container.innerHTML = html;
    }

    function renderDayView(list) {
        const container = document.getElementById('calDayGrid');
        if (!container) return;
        const dateStr = toDateStr(anchorDate);
        const dayEvents = list.filter(m => m.date === dateStr);

        let html = '<div class="mm-cal-day-grid">';
        HOURS.forEach(hr => {
            const hrStr = `${pad(hr)}:00`;
            const slotEvents = dayEvents.filter(m => parseInt(m.time.slice(0, 2), 10) === hr);
            html += `<div class="mm-cal-time-label">${hrStr}</div>`;
            html += `<div class="mm-cal-time-slot d-flex flex-column gap-1"
                          onclick="CalendarUI.openCreateModal('${dateStr}', '${hrStr}')"
                          ondragover="CalendarUI.onDragOver(event)"
                          ondragleave="CalendarUI.onDragLeave(event)"
                          ondrop="CalendarUI.onDrop(event, '${dateStr}', '${hrStr}')">
                        ${slotEvents.map(renderEventPill).join('')}
                     </div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    }

    function render() {
        updatePeriodLabel();
        const filtered = getFilteredMeetings();
        const badge = document.getElementById('calSummaryBadge');
        if (badge) badge.textContent = `${filtered.length} meeting(s) shown`;

        document.getElementById('calMonthView').classList.toggle('d-none', currentView !== 'month');
        document.getElementById('calWeekView').classList.toggle('d-none', currentView !== 'week');
        document.getElementById('calDayView').classList.toggle('d-none', currentView !== 'day');

        if (currentView === 'month') renderMonthView(filtered);
        else if (currentView === 'week') renderWeekView(filtered);
        else renderDayView(filtered);
    }

    function navigate(step) {
        if (currentView === 'month') anchorDate = new Date(anchorDate.getFullYear(), anchorDate.getMonth() + step, 1);
        else if (currentView === 'week') anchorDate = new Date(anchorDate.getFullYear(), anchorDate.getMonth(), anchorDate.getDate() + step * 7);
        else anchorDate = new Date(anchorDate.getFullYear(), anchorDate.getMonth(), anchorDate.getDate() + step);
        render();
    }

    function goToday() {
        anchorDate = parseDate(todayStr);
        render();
    }

    function setView(view) {
        currentView = view;
        document.querySelectorAll('.mm-cal-view-btn').forEach(b => {
            const active = b.dataset.view === view;
            b.classList.toggle('btn-mm-primary', active);
            b.classList.toggle('btn-mm-secondary', !active);
        });
        render();
    }

    function onDragStart(ev, code) {
        draggedCode = code;
        ev.dataTransfer.effectAllowed = 'move';
    }
    function onDragOver(ev) {
        ev.preventDefault();
        ev.currentTarget.classList.add('drag-over');
    }
    function onDragLeave(ev) {
        ev.currentTarget.classList.remove('drag-over');
    }
    async function onDrop(ev, newDate, newTime) {
        ev.preventDefault();
        ev.currentTarget.classList.remove('drag-over');
        if (!draggedCode) return;
        const code = draggedCode;
        draggedCode = null;
        try {
            const payload = newTime ? { id: code, date: newDate, time: newTime } : { id: code, date: newDate };
            const res = await MeetMind.api(`${window.MM_BASE || ''}/meetings/reschedule`, payload);
            const idx = meetings.findIndex(m => m.id === code);
            if (idx !== -1 && res.meeting) {
                meetings[idx] = res.meeting;
            } else if (idx !== -1) {
                meetings[idx].date = newDate;
                if (newTime) meetings[idx].time = newTime;
            }
            render();
            MeetMind.toast(res.message || `Rescheduled ${code}`, 'success');
        } catch (err) {
            MeetMind.toast(err.message, 'danger');
        }
    }

    function openCreateModal(dateStr = null, timeStr = '10:00') {
        document.getElementById('calNewTitle').value = '';
        document.getElementById('calNewDate').value = dateStr || todayStr;
        document.getElementById('calNewTime').value = timeStr;
        new bootstrap.Modal(document.getElementById('mmCalCreateModal')).show();
    }

    function openPopup(code) {
        const m = meetings.find(x => x.id === code);
        if (!m) return;
        activePopupMeeting = m;
        document.getElementById('calModalStatus').textContent = m.status;
        document.getElementById('calModalTitle').textContent = m.title;
        document.getElementById('calModalMeta').textContent = `${m.date} · ${m.time} – ${m.end_time} (${m.duration}) · Host: ${m.host} · ${m.department || 'General'}`;
        document.getElementById('calModalDesc').textContent = m.description || 'No description provided.';
        document.getElementById('calModalDetailsBtn').href = `${window.MM_BASE || ''}/meetings/show?id=${m.id}`;
        document.getElementById('calModalJoinBtn').href = `${window.MM_BASE || ''}/meeting-room/prejoin?id=${m.id}`;
        new bootstrap.Modal(document.getElementById('mmCalPopupModal')).show();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('mmCalendarApp');
        if (!app) return;
        todayStr = app.dataset.today || toDateStr(new Date());
        anchorDate = parseDate(todayStr);
        try {
            meetings = JSON.parse(app.dataset.meetings || '[]');
        } catch {
            meetings = [];
        }

        document.querySelectorAll('.mm-cal-view-btn').forEach(btn => {
            btn.addEventListener('click', () => setView(btn.dataset.view));
        });
        document.getElementById('calSearchInput')?.addEventListener('input', render);
        document.getElementById('calDeptFilter')?.addEventListener('change', render);
        document.getElementById('calStatusFilter')?.addEventListener('change', render);

        document.getElementById('calModalCopyBtn')?.addEventListener('click', () => {
            if (activePopupMeeting) MeetMind.copyText(activePopupMeeting.invite_link, 'Invite link copied!');
        });

        document.getElementById('calModalCancelBtn')?.addEventListener('click', () => {
            if (!activePopupMeeting) return;
            const code = activePopupMeeting.id;
            MeetMind.confirmAction({ title: 'Cancel this meeting?', text: 'Status will update to Cancelled.', confirmText: 'Cancel Meeting' }, async () => {
                try {
                    await MeetMind.api(`${window.MM_BASE || ''}/meetings/cancel`, { id: code });
                    const m = meetings.find(x => x.id === code);
                    if (m) m.status = 'Cancelled';
                    bootstrap.Modal.getInstance(document.getElementById('mmCalPopupModal'))?.hide();
                    render();
                    MeetMind.toast('Meeting cancelled', 'warning');
                } catch (err) {
                    MeetMind.toast(err.message, 'danger');
                }
            });
        });

        document.getElementById('mmCalQuickForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            const fd = new FormData(form);
            try {
                const res = await fetch(`${window.MM_BASE || ''}/meetings/create`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.error || 'Failed to schedule meeting');
                if (data.meeting) meetings.unshift(data.meeting);
                bootstrap.Modal.getInstance(document.getElementById('mmCalCreateModal'))?.hide();
                form.classList.remove('was-validated');
                render();
                MeetMind.toast(data.message || 'Meeting scheduled!', 'success');
            } catch (err) {
                MeetMind.toast(err.message, 'danger');
            }
        });

        render();
    });

    return { navigate, goToday, setView, onDragStart, onDragOver, onDragLeave, onDrop, openCreateModal, openPopup };
})();
