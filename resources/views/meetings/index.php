<?php $pageScripts = ['js/meetings.js']; ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meetings</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Schedule, launch, and manage all organization video meetings</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(url('/meetings/instant')) ?>" class="btn-mm-secondary">
            <i data-lucide="zap" style="width:15px;height:15px;"></i> Instant Meeting
        </a>
        <a href="<?= e(url('/meetings/create')) ?>" class="btn-mm-primary">
            <i data-lucide="plus" style="width:15px;height:15px;"></i> Schedule Meeting
        </a>
    </div>
</div>

<div class="mm-card">
    <div class="px-4 pt-3">
        <div class="mm-tabs" id="mmMeetingTabs">
            <button class="mm-tab-btn <?= $activeTab === 'all' ? 'active' : '' ?>" data-tab="all">All Meetings</button>
            <button class="mm-tab-btn <?= $activeTab === 'upcoming' ? 'active' : '' ?>" data-tab="Upcoming">Upcoming</button>
            <button class="mm-tab-btn <?= $activeTab === 'in-progress' ? 'active' : '' ?>" data-tab="In Progress">In Progress</button>
            <button class="mm-tab-btn <?= $activeTab === 'completed' ? 'active' : '' ?>" data-tab="Completed">Completed</button>
            <button class="mm-tab-btn <?= $activeTab === 'cancelled' ? 'active' : '' ?>" data-tab="Cancelled">Cancelled</button>
        </div>
    </div>

    <!-- Search, Filter, Sort -->
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <input type="search" id="mmMeetingSearch" class="mm-input" style="max-width:260px;" placeholder="Search meeting title or host...">
            <select id="mmMeetingDeptFilter" class="mm-select" style="max-width:170px;">
                <option value="">All Departments</option>
                <option value="Product">Product</option>
                <option value="Engineering">Engineering</option>
                <option value="Design">Design</option>
                <option value="Growth">Growth</option>
                <option value="AI Research">AI Research</option>
            </select>
            <select id="mmMeetingSort" class="mm-select" style="max-width:170px;">
                <option value="newest">Sort: Date (Newest)</option>
                <option value="oldest">Sort: Date (Oldest)</option>
                <option value="participants">Sort: Participants</option>
            </select>
        </div>
        <div style="font-size:12.5px;color:var(--mm-text-secondary);">
            Showing <span id="mmMeetingCount"><?= count($meetings) ?></span> meetings
        </div>
    </div>

    <div class="mm-table-wrap">
        <table class="mm-table" id="mmMeetingsTable">
            <thead>
                <tr>
                    <th>Meeting Title</th>
                    <th>Date & Time</th>
                    <th>Host</th>
                    <th>Participants</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>AI Summary</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($meetings as $m): ?>
                    <?php
                    $statusClass = match ($m['status']) {
                        'In Progress' => 'mm-badge-success',
                        'Upcoming' => 'mm-badge-primary',
                        'Completed' => 'mm-badge-neutral',
                        default => 'mm-badge-danger',
                    };
                    $aiClass = $m['ai_summary_status'] === 'Ready' ? 'mm-badge-ai' : ($m['ai_summary_status'] === 'Live Capturing' ? 'mm-badge-success' : 'mm-badge-neutral');
                    ?>
                    <tr class="mm-meeting-row"
                        data-status="<?= e($m['status']) ?>"
                        data-dept="<?= e($m['department']) ?>"
                        data-date="<?= e($m['date']) ?>"
                        data-participants="<?= (int) $m['participant_count'] ?>"
                        data-search="<?= e(strtolower($m['title'] . ' ' . $m['host'] . ' ' . $m['id'])) ?>">
                        <td>
                            <div class="fw-semibold">
                                <a href="<?= e(url('/meetings/show?id=' . $m['id'])) ?>" style="color:var(--mm-text);"><?= e($m['title']) ?></a>
                            </div>
                            <div style="font-size:11.5px;color:var(--mm-text-secondary);"><?= e($m['id']) ?> · <?= e($m['department']) ?></div>
                        </td>
                        <td>
                            <div class="fw-medium"><?= e($m['date']) ?></div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($m['time']) ?> – <?= e($m['end_time']) ?></div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="mm-avatar mm-avatar-sm" style="background:#5146E5;"><?= e($m['host_initials']) ?></span>
                                <span><?= e($m['host']) ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="mm-avatar-stack">
                                    <?php foreach (array_slice($m['participants'], 0, 3) as $p): ?>
                                        <span class="mm-avatar mm-avatar-sm" style="background:<?= e($p['color']) ?>;"><?= e(initials($p['name'])) ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <span style="font-size:12px;color:var(--mm-text-secondary);"><?= (int) $m['participant_count'] ?></span>
                            </div>
                        </td>
                        <td><?= e($m['duration']) ?></td>
                        <td><span class="mm-badge <?= $statusClass ?>"><?= e($m['status']) ?></span></td>
                        <td><span class="mm-badge <?= $aiClass ?>"><i data-lucide="sparkles" style="width:11px;height:11px;"></i> <?= e($m['ai_summary_status']) ?></span></td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                <?php if (in_array($m['status'], ['Upcoming', 'In Progress'], true)): ?>
                                    <a href="<?= e(url('/meeting-room/prejoin?id=' . $m['id'])) ?>" class="btn-mm-primary btn-sm py-1 px-2" style="font-size:12px;">Join</a>
                                <?php endif; ?>
                                <button type="button" class="btn-mm-icon" style="width:30px;height:30px;" title="Copy Invite Link" onclick="MeetMind.copyText('<?= e($m['invite_link']) ?>','Meeting invite link copied!')">
                                    <i data-lucide="link" style="width:14px;height:14px;"></i>
                                </button>
                                <div class="dropdown">
                                    <button class="btn-mm-icon" style="width:30px;height:30px;" data-bs-toggle="dropdown"><i data-lucide="more-vertical" style="width:14px;height:14px;"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="<?= e(url('/meetings/show?id=' . $m['id'])) ?>"><i data-lucide="eye" style="width:14px;height:14px;"></i> View Details</a></li>
                                        <li><a class="dropdown-item" href="<?= e(url('/ai-notes?id=' . $m['id'])) ?>"><i data-lucide="sparkles" style="width:14px;height:14px;"></i> AI Summary</a></li>
                                        <li><button class="dropdown-item" type="button" onclick="openEditMeetingModal('<?= e($m['id']) ?>','<?= e($m['title']) ?>')"><i data-lucide="pencil" style="width:14px;height:14px;"></i> Edit Meeting</button></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><button class="dropdown-item text-warning" type="button" onclick="MeetMind.confirmAction({title:'Cancel this meeting?',text:'Participants will be notified.',confirmText:'Cancel Meeting'}, ()=>MeetMind.toast('Meeting <?= e($m['id']) ?> cancelled','warning'))"><i data-lucide="x-circle" style="width:14px;height:14px;"></i> Cancel Meeting</button></li>
                                        <li><button class="dropdown-item text-danger" type="button" onclick="MeetMind.confirmAction({title:'Delete meeting permanently?',text:'This removes meeting metadata from your workspace.',confirmText:'Delete'}, ()=>MeetMind.toast('Meeting <?= e($m['id']) ?> deleted','danger'))"><i data-lucide="trash-2" style="width:14px;height:14px;"></i> Delete Meeting</button></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="mmMeetingsEmpty" class="d-none">
        <?php \App\Helpers\View::partial('components/empty-state', ['title' => 'No matching meetings', 'message' => 'Adjust your tab, search query, or department filter.', 'icon' => 'video-off']); ?>
    </div>

    <!-- Pagination -->
    <div class="px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div style="font-size:12.5px;color:var(--mm-text-secondary);">Page 1 of 3</div>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="MeetMind.toast('Loaded page 2','primary');return false;">2</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="MeetMind.toast('Loaded page 3','primary');return false;">3</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="MeetMind.toast('Loaded page 2','primary');return false;">Next</a></li>
            </ul>
        </nav>
    </div>
</div>

<!-- Edit Meeting Modal -->
<div class="modal fade" id="mmEditMeetingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="event.preventDefault(); bootstrap.Modal.getInstance(document.getElementById('mmEditMeetingModal')).hide(); MeetMind.toast('Meeting updated successfully!','success');">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">Meeting ID</label>
                        <input id="editMeetingId" type="text" class="mm-input" readonly>
                    </div>
                    <div>
                        <label class="mm-label">Meeting Title</label>
                        <input id="editMeetingTitle" type="text" class="mm-input" required>
                    </div>
                    <div>
                        <label class="mm-label">Duration</label>
                        <select class="mm-select">
                            <option>30 minutes</option>
                            <option selected>45 minutes</option>
                            <option>60 minutes</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-mm-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
