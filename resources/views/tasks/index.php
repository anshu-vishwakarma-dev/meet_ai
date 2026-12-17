<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Action Items & Tasks</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Track meeting commitments across List, Kanban, and Calendar views</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="btn-group">
            <button type="button" class="btn-mm-primary task-view-btn" data-view="list">List</button>
            <button type="button" class="btn-mm-secondary task-view-btn" data-view="kanban">Kanban</button>
            <button type="button" class="btn-mm-secondary task-view-btn" data-view="calendar">Calendar</button>
        </div>
        <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#mmCreateTaskModal">
            <i data-lucide="plus" style="width:15px;height:15px;"></i> New Task
        </button>
    </div>
</div>

<!-- Filters -->
<div class="mm-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex flex-wrap gap-2">
        <input type="search" id="taskSearchInput" class="mm-input" style="max-width:250px;" placeholder="Search tasks or assignees...">
        <select id="taskStatusFilter" class="mm-select" style="max-width:170px;">
            <option value="">All Statuses</option>
            <option>To Do</option>
            <option>In Progress</option>
            <option>Review</option>
            <option>Completed</option>
        </select>
        <select id="taskPriorityFilter" class="mm-select" style="max-width:160px;">
            <option value="">All Priorities</option>
            <option>High</option>
            <option>Medium</option>
            <option>Low</option>
        </select>
    </div>
    <span style="font-size:12.5px;color:var(--mm-text-secondary);"><?= count($tasks) ?> total action items</span>
</div>

<!-- List View -->
<div id="taskListView" class="mm-card">
    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Source Meeting</th>
                    <th>Assigned To</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $t): ?>
                    <?php
                    $prioCls = match ($t['priority']) { 'High' => 'mm-badge-danger', 'Medium' => 'mm-badge-warning', default => 'mm-badge-neutral' };
                    $assigneeName = $t['assignee_name'] ?: 'Unassigned';
                    ?>
                    <tr class="task-row"
                        data-status="<?= e($t['status']) ?>"
                        data-priority="<?= e($t['priority']) ?>"
                        data-search="<?= e(strtolower($t['title'] . ' ' . $assigneeName . ' ' . ($t['source_meeting'] ?? ''))) ?>">
                        <td>
                            <div class="fw-semibold"><?= e($t['title']) ?></div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);">Created by <?= e($t['created_by_label']) ?></div>
                        </td>
                        <td>
                            <?php if (!empty($t['meeting_code'])): ?>
                                <a href="<?= e(url('/meetings/show?id=' . $t['meeting_code'])) ?>" style="font-size:13px;"><?= e($t['source_meeting']) ?></a>
                            <?php else: ?>
                                <span style="font-size:12.5px;color:var(--mm-text-secondary);">Manual Task</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="mm-avatar mm-avatar-sm" style="background:<?= e($t['assignee_color'] ?: '#5146E5') ?>;"><?= e(initials($assigneeName)) ?></span>
                                <span><?= e($assigneeName) ?></span>
                            </div>
                        </td>
                        <td><span class="mm-badge <?= $prioCls ?>"><?= e($t['priority']) ?></span></td>
                        <td><?= e($t['due_date']) ?></td>
                        <td>
                            <select class="mm-select py-1 px-2" style="width:auto;font-size:12.5px;" onchange="updateTaskStatus(<?= (int) $t['id'] ?>, this.value)">
                                <?php foreach (['To Do', 'In Progress', 'Review', 'Completed'] as $st): ?>
                                    <option <?= $t['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn-mm-secondary btn-sm py-1 px-2" onclick="openTaskComments(<?= (int) $t['id'] ?>, '<?= e($t['title']) ?>')">
                                <i data-lucide="message-circle" style="width:13px;height:13px;"></i> <?= (int) $t['comments_count'] ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Kanban View -->
<div id="taskKanbanView" class="d-none">
    <div class="mm-kanban-grid">
        <?php foreach (['To Do', 'In Progress', 'Review', 'Completed'] as $col): ?>
            <div class="mm-kanban-col" ondragover="event.preventDefault()" ondrop="dropTaskCard(event, '<?= $col ?>')">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="fw-bold" style="font-size:13.5px;"><?= $col ?></span>
                    <span class="mm-badge mm-badge-neutral"><?= count(array_filter($tasks, fn($x) => $x['status'] === $col)) ?></span>
                </div>
                <?php foreach (array_filter($tasks, fn($x) => $x['status'] === $col) as $t): ?>
                    <?php $aName = $t['assignee_name'] ?: 'U'; ?>
                    <div class="mm-kanban-card" id="k-<?= (int) $t['id'] ?>" data-task-id="<?= (int) $t['id'] ?>" draggable="true" ondragstart="dragTaskCard(event, 'k-<?= (int) $t['id'] ?>')">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="mm-badge <?= $t['priority'] === 'High' ? 'mm-badge-danger' : 'mm-badge-warning' ?>"><?= e($t['priority']) ?></span>
                            <span style="font-size:11.5px;color:var(--mm-text-secondary);"><?= e($t['due_date']) ?></span>
                        </div>
                        <div class="fw-semibold mb-2" style="font-size:13.5px;"><?= e($t['title']) ?></div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="mm-avatar mm-avatar-sm" style="background:<?= e($t['assignee_color'] ?: '#5146E5') ?>;"><?= e(initials($aName)) ?></span>
                            <span style="font-size:11.5px;color:var(--mm-text-secondary);"><?= e($t['meeting_code'] ?: $t['task_code']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Calendar View -->
<div id="taskCalendarView" class="d-none mm-card p-4">
    <h5 class="mb-3" style="font-size:15.5px;">Task Deadlines</h5>
    <div class="d-grid gap-2">
        <?php foreach ($tasks as $t): ?>
            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="border-color:var(--mm-border) !important;">
                <div>
                    <div class="fw-semibold"><?= e($t['due_date']) ?> — <?= e($t['title']) ?></div>
                    <div style="font-size:12.5px;color:var(--mm-text-secondary);">Assignee: <?= e($t['assignee_name'] ?: 'Unassigned') ?> · Status: <?= e($t['status']) ?></div>
                </div>
                <span class="mm-badge mm-badge-primary"><?= e($t['priority']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Create Task Modal -->
<div class="modal fade" id="mmCreateTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Create Action Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= e(url('/tasks/create')) ?>" class="needs-validation" novalidate>
                <?= csrf_field() ?>
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">Task Title *</label>
                        <input type="text" name="title" class="mm-input form-control" required>
                    </div>
                    <div>
                        <label class="mm-label">Related Meeting (Optional)</label>
                        <select name="meeting_id" class="mm-select">
                            <option value="">None (Manual Task)</option>
                            <?php foreach ($meetings as $m): ?>
                                <option value="<?= (int) $m['db_id'] ?>"><?= e($m['id'] . ' — ' . $m['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <label class="mm-label">Assign To</label>
                            <select name="assigned_to" class="mm-select">
                                <?php foreach ($team as $mb): ?><option value="<?= (int) $mb['id'] ?>"><?= e($mb['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="mm-label">Priority</label>
                            <select name="priority" class="mm-select"><option>High</option><option selected>Medium</option><option>Low</option></select>
                        </div>
                    </div>
                    <div>
                        <label class="mm-label">Due Date</label>
                        <input type="date" name="due_date" class="mm-input" value="<?= date('Y-m-d', strtotime('+5 days')) ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-mm-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Comments Modal -->
<div class="modal fade" id="mmTaskCommentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="taskCommentTitle">Task Comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="taskCommentsList" class="d-grid gap-2 mb-3"></div>
                <form onsubmit="event.preventDefault(); postTaskComment();">
                    <textarea id="taskCommentInput" class="mm-textarea mb-2" rows="2" placeholder="Add a comment..." required></textarea>
                    <button type="submit" class="btn-mm-primary btn-sm">Post Comment</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let activeTaskId = null;
let draggedTaskId = null;
function dragTaskCard(e, id) { draggedTaskId = id; }
async function dropTaskCard(e, col) {
    e.preventDefault();
    const card = document.getElementById(draggedTaskId);
    if (!card) return;
    try {
        await MeetMind.api('<?= e(url('/tasks/update-status')) ?>', { id: card.dataset.taskId, status: col });
        e.currentTarget.appendChild(card);
        MeetMind.toast(`Moved task to "${col}"`, 'success');
    } catch (err) { MeetMind.toast(err.message, 'danger'); }
}
async function updateTaskStatus(id, status) {
    try {
        await MeetMind.api('<?= e(url('/tasks/update-status')) ?>', { id, status });
        MeetMind.toast('Task status saved', 'success');
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
async function openTaskComments(taskId, title) {
    activeTaskId = taskId;
    document.getElementById('taskCommentTitle').textContent = title;
    const list = document.getElementById('taskCommentsList');
    list.innerHTML = '<div style="font-size:12.5px;color:var(--mm-text-secondary);">Loading comments...</div>';
    new bootstrap.Modal(document.getElementById('mmTaskCommentsModal')).show();
    try {
        const data = await MeetMind.api('<?= e(url('/tasks/comments?task_id=')) ?>' + taskId, {}, 'GET');
        list.innerHTML = data.comments.length
            ? data.comments.map(c => `<div class="p-2 rounded-3" style="background:var(--mm-surface-subtle);font-size:13px;"><strong>${c.author_name}:</strong> ${c.comment_text}</div>`).join('')
            : '<div style="font-size:12.5px;color:var(--mm-text-secondary);">No comments yet.</div>';
    } catch (e) { list.innerHTML = ''; }
}
async function postTaskComment() {
    const input = document.getElementById('taskCommentInput');
    const comment = input.value.trim();
    if (!comment || !activeTaskId) return;
    try {
        const res = await MeetMind.api('<?= e(url('/tasks/comment')) ?>', { task_id: activeTaskId, comment });
        const list = document.getElementById('taskCommentsList');
        list.innerHTML += `<div class="p-2 rounded-3" style="background:var(--mm-surface-subtle);font-size:13px;"><strong>${res.author}:</strong> ${res.comment}</div>`;
        input.value = '';
        MeetMind.toast('Comment posted!', 'success');
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
}
document.querySelectorAll('.task-view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.task-view-btn').forEach(b => { b.classList.remove('btn-mm-primary'); b.classList.add('btn-mm-secondary'); });
        btn.classList.remove('btn-mm-secondary'); btn.classList.add('btn-mm-primary');
        const v = btn.dataset.view;
        document.getElementById('taskListView').classList.toggle('d-none', v !== 'list');
        document.getElementById('taskKanbanView').classList.toggle('d-none', v !== 'kanban');
        document.getElementById('taskCalendarView').classList.toggle('d-none', v !== 'calendar');
    });
});
function filterTasks() {
    const q = (document.getElementById('taskSearchInput')?.value || '').trim().toLowerCase();
    const st = document.getElementById('taskStatusFilter')?.value || '';
    const pr = document.getElementById('taskPriorityFilter')?.value || '';
    document.querySelectorAll('.task-row').forEach(r => {
        const show = (!q || r.dataset.search.includes(q)) && (!st || r.dataset.status === st) && (!pr || r.dataset.priority === pr);
        r.classList.toggle('d-none', !show);
    });
}
document.getElementById('taskSearchInput')?.addEventListener('input', filterTasks);
document.getElementById('taskStatusFilter')?.addEventListener('change', filterTasks);
document.getElementById('taskPriorityFilter')?.addEventListener('change', filterTasks);
</script>
