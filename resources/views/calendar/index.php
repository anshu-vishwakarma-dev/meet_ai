<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meeting Calendar</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Drag and drop events to reschedule · Click any meeting to inspect details</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="btn-group" role="group" aria-label="Calendar Views">
            <button type="button" class="btn-mm-secondary mm-cal-view-btn" data-view="day">Day</button>
            <button type="button" class="btn-mm-secondary mm-cal-view-btn" data-view="week">Week</button>
            <button type="button" class="btn-mm-primary mm-cal-view-btn" data-view="month">Month</button>
        </div>
        <a href="<?= e(url('/meetings/create')) ?>" class="btn-mm-primary">
            <i data-lucide="plus" style="width:15px;height:15px;"></i> Schedule
        </a>
    </div>
</div>

<div class="mm-card">
    <div class="mm-card-header">
        <div class="d-flex align-items-center gap-2">
            <h5 style="font-size:16px;">December 2026</h5>
            <span class="mm-badge mm-badge-primary">Today: Dec 14</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <select id="calDeptFilter" class="mm-select" style="max-width:170px;">
                <option value="">All Departments</option>
                <option value="Product">Product</option>
                <option value="Engineering">Engineering</option>
                <option value="Design">Design</option>
                <option value="Growth">Growth</option>
            </select>
        </div>
    </div>

    <!-- Month View -->
    <div id="calMonthView">
        <div class="d-grid" style="grid-template-columns:repeat(7,1fr);background:var(--mm-surface-subtle);border-bottom:1px solid var(--mm-border);">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow): ?>
                <div class="py-2 px-3 fw-semibold" style="font-size:12px;color:var(--mm-text-secondary);"><?= $dow ?></div>
            <?php endforeach; ?>
        </div>
        <div class="mm-cal-month-grid">
            <?php
            $eventsByDay = [];
            foreach ($meetings as $m) {
                $dayNum = (int) date('j', strtotime($m['date']));
                $eventsByDay[$dayNum][] = $m;
            }
            for ($day = 7; $day <= 27; $day++):
                $isToday = $day === 14;
            ?>
                <div class="mm-cal-cell" data-day="<?= $day ?>" ondragover="event.preventDefault()" ondrop="dropCalEvent(event, <?= $day ?>)">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold <?= $isToday ? 'mm-badge mm-badge-primary' : '' ?>" style="font-size:12px;"><?= $day ?></span>
                        <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size:11px;color:var(--mm-text-secondary);" onclick="location.href='<?= e(url('/meetings/create')) ?>'">+</button>
                    </div>
                    <?php foreach ($eventsByDay[$day] ?? [] as $ev): ?>
                        <?php
                        $bg = match ($ev['status']) {
                            'In Progress' => '#DCFCE7;color:#15803D',
                            'Upcoming' => '#E0E7FF;color:#4338CA',
                            'Completed' => '#F1F5F9;color:#475569',
                            default => '#FEE2E2;color:#B91C1C',
                        };
                        ?>
                        <div class="mm-cal-event"
                             id="cal-ev-<?= e($ev['id']) ?>"
                             draggable="true"
                             ondragstart="dragCalEvent(event, 'cal-ev-<?= e($ev['id']) ?>')"
                             style="background:<?= $bg ?>;"
                             data-dept="<?= e($ev['department']) ?>"
                             onclick='showCalPopup(<?= json_encode($ev) ?>)'>
                            <?= e($ev['time']) ?> · <?= e($ev['title']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Week View -->
    <div id="calWeekView" class="d-none p-4">
        <h6 class="mb-3">Week of Dec 14 – Dec 20, 2026</h6>
        <div class="row g-3">
            <?php foreach (['Mon Dec 14', 'Tue Dec 15', 'Wed Dec 16', 'Thu Dec 17', 'Fri Dec 18'] as $idx => $label): ?>
                <div class="col-md">
                    <div class="p-3 rounded-3 border h-100" style="border-color:var(--mm-border) !important;background:var(--mm-surface-subtle);">
                        <div class="fw-semibold mb-2" style="font-size:13px;"><?= $label ?></div>
                        <?php
                        $dayTarget = 14 + $idx;
                        foreach ($eventsByDay[$dayTarget] ?? [] as $ev): ?>
                            <div class="p-2 mb-2 rounded-2 border bg-white" style="border-color:var(--mm-border) !important;cursor:pointer;" onclick='showCalPopup(<?= json_encode($ev) ?>)'>
                                <div class="fw-semibold" style="font-size:12.5px;color:#172033;"><?= e($ev['title']) ?></div>
                                <div style="font-size:11px;color:#64748B;"><?= e($ev['time']) ?> · <?= e($ev['duration']) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($eventsByDay[$dayTarget])): ?>
                            <div style="font-size:12px;color:var(--mm-text-secondary);">No meetings</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Day View -->
    <div id="calDayView" class="d-none p-4">
        <h6 class="mb-3">Monday, December 14, 2026</h6>
        <div class="d-grid gap-2">
            <?php foreach ($eventsByDay[14] ?? [] as $ev): ?>
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="border-color:var(--mm-border) !important;">
                    <div>
                        <div class="fw-semibold"><?= e($ev['title']) ?></div>
                        <div style="font-size:12.5px;color:var(--mm-text-secondary);"><?= e($ev['time']) ?> – <?= e($ev['end_time']) ?> · Host: <?= e($ev['host']) ?></div>
                    </div>
                    <a href="<?= e(url('/meeting-room/prejoin?id=' . $ev['id'])) ?>" class="btn-mm-primary btn-sm">Join</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Calendar Meeting Popup Modal -->
<div class="modal fade" id="mmCalPopupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="calModalTitle">Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2" id="calModalMeta" style="font-size:13px;color:var(--mm-text-secondary);"></div>
                <p id="calModalDesc" style="font-size:13.5px;"></p>
            </div>
            <div class="modal-footer">
                <a id="calModalDetailsBtn" href="#" class="btn-mm-secondary">Details</a>
                <a id="calModalJoinBtn" href="#" class="btn-mm-primary">Join Room</a>
            </div>
        </div>
    </div>
</div>

<script>
let draggedEventId = null;
function dragCalEvent(ev, id) { draggedEventId = id; }
function dropCalEvent(ev, day) {
    ev.preventDefault();
    if (!draggedEventId) return;
    const node = document.getElementById(draggedEventId);
    const cell = document.querySelector(`.mm-cal-cell[data-day="${day}"]`);
    if (node && cell) {
        cell.appendChild(node);
        MeetMind.toast(`Rescheduled meeting to December ${day}, 2026`, 'success');
    }
}
function showCalPopup(m) {
    document.getElementById('calModalTitle').textContent = m.title;
    document.getElementById('calModalMeta').textContent = `${m.date} · ${m.time} (${m.duration}) · Host: ${m.host}`;
    document.getElementById('calModalDesc').textContent = m.description;
    document.getElementById('calModalDetailsBtn').href = '<?= e(url('/meetings/show?id=')) ?>' + m.id;
    document.getElementById('calModalJoinBtn').href = '<?= e(url('/meeting-room/prejoin?id=')) ?>' + m.id;
    new bootstrap.Modal(document.getElementById('mmCalPopupModal')).show();
}
document.querySelectorAll('.mm-cal-view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.mm-cal-view-btn').forEach(b => { b.classList.remove('btn-mm-primary'); b.classList.add('btn-mm-secondary'); });
        btn.classList.remove('btn-mm-secondary'); btn.classList.add('btn-mm-primary');
        const v = btn.dataset.view;
        document.getElementById('calMonthView').classList.toggle('d-none', v !== 'month');
        document.getElementById('calWeekView').classList.toggle('d-none', v !== 'week');
        document.getElementById('calDayView').classList.toggle('d-none', v !== 'day');
    });
});
document.getElementById('calDeptFilter')?.addEventListener('change', (e) => {
    const val = e.target.value;
    document.querySelectorAll('.mm-cal-event').forEach(el => {
        el.classList.toggle('d-none', val && el.dataset.dept !== val);
    });
});
</script>
