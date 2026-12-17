<?php $pageScripts = ['js/meetings.js']; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-size:22px;">Schedule a New Meeting</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure room security, recording preferences, and MeetMind AI assistance</p>
    </div>
    <a href="<?= e(url('/meetings')) ?>" class="btn-mm-secondary">Back to Meetings</a>
</div>

<form id="mmCreateMeetingForm" method="POST" action="<?= e(url('/meetings/create')) ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mm-card">
                <div class="mm-card-header">
                    <h5 style="font-size:15.5px;">Meeting Details</h5>
                </div>
                <div class="mm-card-body d-grid gap-3">
                    <div>
                        <label class="mm-label" for="mTitle">Meeting Title *</label>
                        <input id="mTitle" name="title" type="text" class="mm-input form-control" placeholder="e.g., Q1 Architecture & AI Roadmap Sync" required>
                        <div class="invalid-feedback">Please enter a meeting title.</div>
                    </div>

                    <div>
                        <label class="mm-label" for="mDesc">Meeting Description / Agenda</label>
                        <textarea id="mDesc" name="description" rows="3" class="mm-textarea" placeholder="Add agenda topics so MeetMind AI can structure your summary..."></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="mm-label" for="mDate">Meeting Date *</label>
                            <input id="mDate" name="meeting_date" type="text" class="mm-input form-control js-flatpickr-date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mTime">Start Time *</label>
                            <input id="mTime" name="start_time" type="text" class="mm-input form-control js-flatpickr-time" value="14:00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mDuration">Meeting Duration</label>
                            <select id="mDuration" name="duration_minutes" class="mm-select">
                                <option value="15">15 minutes</option>
                                <option value="30">30 minutes</option>
                                <option value="45" selected>45 minutes</option>
                                <option value="60">60 minutes</option>
                                <option value="90">90 minutes</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="mm-label" for="mDept">Department</label>
                            <select id="mDept" name="department" class="mm-select">
                                <option>Product</option>
                                <option>Engineering</option>
                                <option>Design</option>
                                <option>Growth</option>
                                <option>AI Research</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mTimezone">Time Zone</label>
                            <select id="mTimezone" name="timezone" class="mm-select">
                                <option value="Asia/Kolkata" selected>(UTC+05:30) Asia/Kolkata</option>
                                <option value="America/New_York">(UTC-05:00) America/New_York</option>
                                <option value="Europe/London">(UTC+00:00) Europe/London</option>
                                <option value="Asia/Singapore">(UTC+08:00) Asia/Singapore</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="mm-label" for="mPassword">Meeting Password (Optional)</label>
                            <input id="mPassword" name="meeting_password" type="text" class="mm-input" placeholder="Leave blank for open link">
                        </div>
                    </div>

                    <div>
                        <label class="mm-label">Invite Participants</label>
                        <select id="mParticipants" name="participants[]" class="mm-select" multiple size="4">
                            <?php foreach ($team as $member): ?>
                                <option value="<?= (int) $member['id'] ?>" selected><?= e($member['name']) ?> (<?= e($member['department']) ?> — <?= e($member['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="mt-1" style="font-size:12px;color:var(--mm-text-secondary);">Hold Ctrl/Cmd to select multiple workspace members.</div>
                    </div>

                    <div class="p-3 rounded-3 border" style="border-color:var(--mm-border) !important;background:var(--mm-surface-subtle);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="fw-semibold d-flex align-items-center gap-2" style="font-size:13.5px;">
                                <i data-lucide="message-circle" style="width:16px;height:16px;color:#16A34A;"></i>
                                <span>WhatsApp Notification (Wapzapp)</span>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" name="whatsapp_notify" type="checkbox" value="1" checked>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-7">
                                <label class="mm-label">WhatsApp Number(s)</label>
                                <input type="text" name="whatsapp_numbers" class="mm-input" placeholder="e.g., 8090910253 or 918090910253, 919876543210">
                                <div class="mt-1" style="font-size:11.5px;color:var(--mm-text-secondary);">10-digit Indian numbers automatically get +91 prefix. Separate multiple numbers with commas.</div>
                            </div>
                            <div class="col-md-5">
                                <label class="mm-label">Wapzapp Channel ID (Optional)</label>
                                <input type="text" name="whatsapp_channel_id" class="mm-input" placeholder="Uses default channel if blank">
                            </div>
                        </div>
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
                            <input class="form-check-input" name="waiting_room" type="checkbox" value="1" checked>
                        </div>
                    </div>
                    <hr class="my-1" style="border-color:var(--mm-border);">
                    <div>
                        <label class="mm-label">Recording Settings</label>
                        <select name="recording_setting" class="mm-select">
                            <option value="auto" selected>Auto-record Cloud HD (Host & Audio)</option>
                            <option value="manual">Manual recording by Host</option>
                            <option value="off">Disable recording</option>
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
                            <input class="form-check-input" name="ai_notes_enabled" type="checkbox" value="1" checked>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mm-card p-3 d-grid gap-2">
                <button type="submit" class="btn-mm-primary w-100 py-2">
                    <i data-lucide="calendar-check" style="width:16px;height:16px;"></i> Create Meeting
                </button>
                <button type="submit" name="save_draft" value="1" class="btn-mm-secondary w-100">
                    Save as Draft
                </button>
                <a href="<?= e(url('/meetings')) ?>" class="btn btn-link text-decoration-none text-center" style="color:var(--mm-text-secondary);">Cancel</a>
            </div>
        </div>
    </div>
</form>
