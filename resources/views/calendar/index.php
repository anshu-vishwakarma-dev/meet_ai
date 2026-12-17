<?php $pageScripts = ['js/calendar.js']; ?>
<div id="mmCalendarApp"
     data-today="<?= e(date('Y-m-d')) ?>"
     data-meetings='<?= e(json_encode($meetings, JSON_UNESCAPED_UNICODE)) ?>'>

    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 style="font-size:22px;">Meeting Calendar</h2>
            <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Navigate months, drag-and-drop to reschedule, or click any date/slot to schedule</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group" role="group" aria-label="Calendar Views">
                <button type="button" class="btn-mm-secondary mm-cal-view-btn" data-view="day">Day</button>
                <button type="button" class="btn-mm-secondary mm-cal-view-btn" data-view="week">Week</button>
                <button type="button" class="btn-mm-primary mm-cal-view-btn" data-view="month">Month</button>
            </div>
            <button type="button" class="btn-mm-primary" onclick="CalendarUI.openCreateModal()">
                <i data-lucide="plus" style="width:15px;height:15px;"></i> Schedule Meeting
            </button>
        </div>
    </div>

    <div class="mm-card">
        <!-- Toolbar -->
        <div class="mm-card-header flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <div class="btn-group">
                    <button type="button" class="btn-mm-secondary btn-sm px-2" onclick="CalendarUI.navigate(-1)" title="Previous">
                        <i data-lucide="chevron-left" style="width:16px;height:16px;"></i>
                    </button>
                    <button type="button" class="btn-mm-secondary btn-sm px-3" onclick="CalendarUI.goToday()">Today</button>
                    <button type="button" class="btn-mm-secondary btn-sm px-2" onclick="CalendarUI.navigate(1)" title="Next">
                        <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
                <h5 id="calPeriodLabel" class="ms-2" style="font-size:16px;"><?= date('F Y') ?></h5>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="search" id="calSearchInput" class="mm-input" style="max-width:190px;height:34px;" placeholder="Search meetings...">
                <select id="calDeptFilter" class="mm-select" style="max-width:155px;height:34px;padding:4px 10px;">
                    <option value="">All Departments</option>
                    <option value="Product">Product</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Design">Design</option>
                    <option value="Growth">Growth</option>
                    <option value="AI Research">AI Research</option>
                    <option value="Management">Management</option>
                    <option value="General">General</option>
                </select>
                <select id="calStatusFilter" class="mm-select" style="max-width:145px;height:34px;padding:4px 10px;">
                    <option value="">All Statuses</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Upcoming">Upcoming</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <!-- Legend -->
        <div class="px-4 py-2 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;font-size:12px;">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width:8px;height:8px;background:#5146E5;"></span> Upcoming</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width:8px;height:8px;background:#16A34A;"></span> In Progress</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width:8px;height:8px;background:#64748B;"></span> Completed</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width:8px;height:8px;background:#EF4444;"></span> Cancelled</span>
            </div>
            <div id="calSummaryBadge" style="color:var(--mm-text-secondary);"></div>
        </div>

        <!-- Month View Container -->
        <div id="calMonthView" style="overflow-x:auto;">
            <div style="min-width:680px;">
                <div class="d-grid" style="grid-template-columns:repeat(7,1fr);background:var(--mm-surface-subtle);">
                    <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow): ?>
                        <div class="py-2 px-3 fw-semibold" style="font-size:12px;color:var(--mm-text-secondary);"><?= $dow ?></div>
                    <?php endforeach; ?>
                </div>
                <div id="calMonthGrid" class="mm-cal-month-grid"></div>
            </div>
        </div>

        <!-- Week View Container (7 Days x Hourly Grid) -->
        <div id="calWeekView" class="d-none">
            <div id="calWeekGrid"></div>
        </div>

        <!-- Day View Container (Hourly Timeline) -->
        <div id="calDayView" class="d-none">
            <div id="calDayGrid"></div>
        </div>
    </div>
</div>

<!-- Quick Schedule Modal -->
<div class="modal fade" id="mmCalCreateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Schedule Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="mmCalQuickForm" class="needs-validation" novalidate>
                <?= csrf_field() ?>
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">Meeting Title *</label>
                        <input type="text" name="title" id="calNewTitle" class="mm-input form-control" placeholder="e.g., Weekly Sync" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="mm-label">Date *</label>
                            <input type="date" name="meeting_date" id="calNewDate" class="mm-input form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="mm-label">Start Time *</label>
                            <input type="time" name="start_time" id="calNewTime" class="mm-input form-control" value="10:00" required>
                        </div>
                        <div class="col-4">
                            <label class="mm-label">Duration</label>
                            <select name="duration_minutes" class="mm-select">
                                <option value="15">15 min</option>
                                <option value="30">30 min</option>
                                <option value="45" selected>45 min</option>
                                <option value="60">60 min</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="mm-label">Department</label>
                            <select name="department" class="mm-select">
                                <option>Management</option>
                                <option>Product</option>
                                <option>Engineering</option>
                                <option>Design</option>
                                <option>Growth</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="mm-label">Participants</label>
                            <select name="participants[]" class="mm-select" multiple size="2">
                                <?php foreach ($team as $mb): ?>
                                    <option value="<?= (int) $mb['id'] ?>" selected><?= e($mb['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="mm-label">WhatsApp Number(s)</label>
                            <input type="text" name="whatsapp_numbers" class="mm-input" placeholder="e.g., 8090910253">
                        </div>
                        <div class="col-5">
                            <label class="mm-label">Channel ID (Optional)</label>
                            <input type="text" name="whatsapp_channel_id" class="mm-input" placeholder="Optional">
                        </div>
                    </div>
                    <div>
                        <label class="mm-label">Description</label>
                        <textarea name="description" rows="2" class="mm-textarea" placeholder="Agenda or notes..."></textarea>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="waiting_room" value="1" checked>
                            <label class="form-check-label" style="font-size:12.5px;">Waiting Room</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="ai_notes_enabled" value="1" checked>
                            <label class="form-check-label" style="font-size:12.5px;">AI Notes</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="whatsapp_notify" value="1" checked>
                            <label class="form-check-label" style="font-size:12.5px;">Send WhatsApp</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-mm-primary">Create Meeting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Calendar Meeting Details Popup -->
<div class="modal fade" id="mmCalPopupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <span id="calModalStatus" class="mm-badge mm-badge-primary mb-1">Upcoming</span>
                    <h5 class="modal-title fw-bold" id="calModalTitle">Meeting</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-grid gap-2">
                <div id="calModalMeta" style="font-size:13px;color:var(--mm-text-secondary);"></div>
                <p id="calModalDesc" class="mb-0" style="font-size:13.5px;"></p>
            </div>
            <div class="modal-footer justify-content-between">
                <div class="d-flex gap-2">
                    <button type="button" id="calModalCopyBtn" class="btn-mm-secondary btn-sm">Copy Invite</button>
                    <button type="button" id="calModalCancelBtn" class="btn btn-outline-danger btn-sm">Cancel Meeting</button>
                </div>
                <div class="d-flex gap-2">
                    <a id="calModalDetailsBtn" href="#" class="btn-mm-secondary btn-sm">Details</a>
                    <a id="calModalJoinBtn" href="#" class="btn-mm-primary btn-sm">Join Room</a>
                </div>
            </div>
        </div>
    </div>
</div>
