<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Team Members</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Manage organization members, RBAC roles, and meeting permissions</p>
    </div>
    <button type="button" class="btn-mm-primary" data-bs-toggle="modal" data-bs-target="#mmInviteMemberModal">
        <i data-lucide="user-plus" style="width:15px;height:15px;"></i> Invite Member
    </button>
</div>

<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap gap-2">
            <input type="search" id="teamSearchInput" class="mm-input" style="max-width:260px;" placeholder="Search name or email...">
            <select id="teamRoleFilter" class="mm-select" style="max-width:190px;">
                <option value="">All Roles</option>
                <option>Organization Owner</option>
                <option>Organization Admin</option>
                <option>Manager</option>
                <option>Member</option>
            </select>
        </div>
        <span style="font-size:12.5px;color:var(--mm-text-secondary);"><?= count($members) ?> workspace members</span>
    </div>

    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Permissions</th>
                    <th>Last Active</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $mb): ?>
                    <?php
                    $roleBadge = match ($mb['role']) {
                        'Organization Owner' => 'mm-badge-primary',
                        'Organization Admin' => 'mm-badge-ai',
                        'Manager' => 'mm-badge-warning',
                        default => 'mm-badge-neutral',
                    };
                    $statusBadge = match ($mb['status']) {
                        'Active' => 'mm-badge-success',
                        'Invited' => 'mm-badge-primary',
                        default => 'mm-badge-danger',
                    };
                    ?>
                    <tr class="team-row" data-role="<?= e($mb['role']) ?>" data-search="<?= e(strtolower($mb['name'] . ' ' . $mb['email'] . ' ' . $mb['department'])) ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="mm-avatar" style="background:<?= e($mb['color']) ?>;"><?= e(initials($mb['name'])) ?></span>
                                <div>
                                    <div class="fw-semibold"><?= e($mb['name']) ?></div>
                                    <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($mb['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="mm-badge <?= $roleBadge ?>"><?= e($mb['role']) ?></span></td>
                        <td><?= e($mb['department']) ?></td>
                        <td><span class="mm-badge <?= $statusBadge ?>"><?= e($mb['status']) ?></span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <span class="mm-badge <?= $mb['can_record'] ? 'mm-badge-neutral' : 'mm-badge-danger' ?>"><?= $mb['can_record'] ? 'Can Record' : 'No Record' ?></span>
                                <span class="mm-badge <?= $mb['can_ai'] ? 'mm-badge-ai' : 'mm-badge-neutral' ?>">AI</span>
                            </div>
                        </td>
                        <td style="color:var(--mm-text-secondary);font-size:12.5px;"><?= e($mb['last_active']) ?></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn-mm-icon" style="width:30px;height:30px;" data-bs-toggle="dropdown"><i data-lucide="more-horizontal" style="width:15px;height:15px;"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item" type="button" onclick="MeetMind.toast('Updated role for <?= e($mb['name']) ?>','success')"><i data-lucide="shield" style="width:14px;height:14px;"></i> Change Role</button></li>
                                    <li><button class="dropdown-item" type="button" onclick="MeetMind.toast('Updated meeting permissions','success')"><i data-lucide="sliders" style="width:14px;height:14px;"></i> Meeting Permissions</button></li>
                                    <li><button class="dropdown-item text-warning" type="button" onclick="MeetMind.confirmAction({title:'Deactivate member?',text:'<?= e($mb['name']) ?> will lose workspace access.',confirmText:'Deactivate'}, ()=>MeetMind.toast('Member deactivated','warning'))"><i data-lucide="user-x" style="width:14px;height:14px;"></i> Deactivate</button></li>
                                    <li><button class="dropdown-item text-danger" type="button" onclick="MeetMind.confirmAction({title:'Remove member?',text:'Remove <?= e($mb['name']) ?> from Acme Labs Inc.?',confirmText:'Remove'}, ()=>MeetMind.toast('Member removed','danger'))"><i data-lucide="trash-2" style="width:14px;height:14px;"></i> Remove</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Invite Member Modal -->
<div class="modal fade" id="mmInviteMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Invite Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form class="needs-validation" novalidate onsubmit="event.preventDefault(); if(this.checkValidity()){ bootstrap.Modal.getInstance(document.getElementById('mmInviteMemberModal')).hide(); MeetMind.toast('Invitation email sent!','success'); } this.classList.add('was-validated');">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">Work Email *</label>
                        <input type="email" class="mm-input form-control" placeholder="colleague@acmelabs.io" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <label class="mm-label">Role</label>
                            <select class="mm-select">
                                <option>Member</option>
                                <option>Manager</option>
                                <option>Organization Admin</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="mm-label">Department</label>
                            <input type="text" class="mm-input" placeholder="Engineering">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-mm-primary">Send Invitation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterTeam() {
    const q = (document.getElementById('teamSearchInput')?.value || '').trim().toLowerCase();
    const role = document.getElementById('teamRoleFilter')?.value || '';
    document.querySelectorAll('.team-row').forEach(row => {
        const show = (!q || row.dataset.search.includes(q)) && (!role || row.dataset.role === role);
        row.classList.toggle('d-none', !show);
    });
}
document.getElementById('teamSearchInput')?.addEventListener('input', filterTeam);
document.getElementById('teamRoleFilter')?.addEventListener('change', filterTeam);
</script>
