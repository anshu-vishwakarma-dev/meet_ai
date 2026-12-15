<?php $pageScripts = ['js/meetings.js']; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-size:22px;">Schedule a New Meeting</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure room security, recording preferences, and MeetMind AI assistance</p>
    </div>
    <a href="<?= e(url('/meetings')) ?>" class="btn-mm-secondary">Back to Meetings</a>
</div>

<form id="mmCreateMeetingForm" class="needs-validation" novalidate onsubmit="event.preventDefault(); if(this.checkValidity()){ MeetMind.toast('Meeting scheduled and invitations sent!','success'); setTimeout(()=>location.href='<?= e(url('/meetings')) ?>', 700); } this.classList.add('was-validated');">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mm-card">
                <div class="mm-card-header">
                    <h5 style="font-size:15.5px;">Meeting Details</h5>
                </div>
                <div class="mm-card-body d-grid gap-3">
                    <div>
                        <label class="mm-label" for="mTitle">Meeting Title *</label>
                        <input id="mTitle" type="text" class="mm-input form-control" placeholder="e.g., Q1 Architecture & AI Roadmap Sync" required>
                        <div class="invalid-feedback">Please enter a meeting title.</div>
                    </div>

                    <div>
                        <label class="mm-label" for="mDesc">Meeting Description / Agenda</label>
                        <textarea id="mDesc" rows="3" class="mm-textarea" placeholder="Add agenda topics so MeetMind AI can structure your summary..."></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="mm-label" for="mDate">Meeting Date *</label>
                            <input id="mDate" type="text" class="mm-input form-control js-flatpickr-date" value="2026-12-16" required>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mTime">Start Time *</label>
                            <input id="mTime" type="text" class="mm-input form-control js-flatpickr-time" value="14:00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mDuration">Meeting Duration</label>
                            <select id="mDuration" class="mm-select">
                                <option>15 minutes</option>
                                <option>30 minutes</option>
                                <option selected>45 minutes</option>
                                <option>60 minutes</option>
                                <option>90 minutes</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="mm-label" for="mTimezone">Time Zone</label>
                            <select id="mTimezone" class="mm-select">
                                <option value="Asia/Kolkata" selected>(UTC+05:30) Asia/Kolkata</option>
                                <option value="America/New_York">(UTC-05:00) America/New_York</option>
                                <option value="Europe/London">(UTC+00:00) Europe/London</option>
                                <option value="Asia/Singapore">(UTC+08:00) Asia/Singapore</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="mm-label" for="mPassword">Meeting Password (Optional)</label>
                            <input id="mPassword" type="text" class="mm-input" placeholder="Leave blank for link-only access">
                        </div>
                    </div>

                    <div>
                        <label class="mm-label">Invite Participants</label>
                        <select id="mParticipants" class="mm-select" multiple size="4">
                            <?php foreach ($team as $member): ?>
                                <option value="<?= e($member['email']) ?>" selected><?= e($member['name']) ?> (<?= e($member['department']) ?> — <?= e($member['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="mt-1" style="font-size:12px;color:var(--mm-text-secondary);">Hold Ctrl/Cmd to select multiple workspace members.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mm-card mb-4">
                <div class="mm-card-header">
                    <h5 style="font-size:15.5px;">Room & AI Controls</h5>
                </div>
                <div class="mm-card-body d-grid gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-semibold" style="font-size:13.5px;">Waiting Room</div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);">Host admits guests manually</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>
                    <hr class="my-1" style="border-color:var(--mm-border);">
                    <div>
                        <label class="mm-label">Recording Settings</label>
                        <select class="mm-select">
                            <option selected>Auto-record Cloud HD (Host & Audio)</option>
                            <option>Manual recording by Host</option>
                            <option>Disable recording</option>
                        </select>
                    </div>
                    <hr class="my-1" style="border-color:var(--mm-border);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-semibold d-flex align-items-center gap-1" style="font-size:13.5px;">
                                <i data-lucide="sparkles" style="width:14px;height:14px;color:var(--mm-ai);"></i> AI Meeting Notes
                            </div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);">Live transcript & post-call summary</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mm-card p-3 d-grid gap-2">
                <button type="submit" class="btn-mm-primary w-100 py-2">
                    <i data-lucide="calendar-check" style="width:16px;height:16px;"></i> Create Meeting
                </button>
                <button type="button" class="btn-mm-secondary w-100" onclick="MeetMind.toast('Meeting saved as draft','primary')">
                    Save as Draft
                </button>
                <a href="<?= e(url('/meetings')) ?>" class="btn btn-link text-decoration-none text-center" style="color:var(--mm-text-secondary);">Cancel</a>
            </div>
        </div>
    </div>
</form>
