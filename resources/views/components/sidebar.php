<?php
$user = current_user();
$role = $user['role'];
$isManagerOrAbove = in_array($role, ['Organization Owner', 'Organization Admin', 'Manager', 'Super Admin'], true);
$isAdminOrOwner = in_array($role, ['Organization Owner', 'Organization Admin', 'Super Admin'], true);

$navGroups = [
    'WORKSPACE' => [
        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => '/dashboard', 'match' => ['/dashboard', '/'], 'visible' => true],
        ['label' => 'Meetings', 'icon' => 'video', 'url' => '/meetings', 'match' => ['/meetings*'], 'visible' => true],
        ['label' => 'Calendar', 'icon' => 'calendar-days', 'url' => '/calendar', 'match' => ['/calendar'], 'visible' => true],
        ['label' => 'Team Members', 'icon' => 'users', 'url' => '/team', 'match' => ['/team'], 'visible' => $isManagerOrAbove],
    ],
    'AI INTELLIGENCE' => [
        ['label' => 'AI Meeting Notes', 'icon' => 'sparkles', 'url' => '/ai-notes', 'match' => ['/ai-notes'], 'visible' => true],
        ['label' => 'Transcripts', 'icon' => 'file-text', 'url' => '/transcripts', 'match' => ['/transcripts'], 'visible' => true],
        ['label' => 'Action Items', 'icon' => 'check-square', 'url' => '/tasks', 'match' => ['/tasks'], 'visible' => true],
        ['label' => 'Meeting Library', 'icon' => 'folder-archive', 'url' => '/library', 'match' => ['/library'], 'visible' => true],
    ],
    'MANAGEMENT' => [
        ['label' => 'Reports & Analytics', 'icon' => 'bar-chart-3', 'url' => '/reports', 'match' => ['/reports'], 'visible' => $isManagerOrAbove],
        ['label' => 'Subscription', 'icon' => 'credit-card', 'url' => '/subscription', 'match' => ['/subscription'], 'visible' => $isAdminOrOwner],
        ['label' => 'Notifications', 'icon' => 'bell', 'url' => '/notifications', 'match' => ['/notifications'], 'visible' => true],
        ['label' => 'Settings', 'icon' => 'settings', 'url' => '/settings', 'match' => ['/settings'], 'visible' => true],
    ],
];
?>
<div id="mmSidebarBackdrop" class="mm-sidebar-backdrop"></div>
<aside id="mmSidebar" class="mm-sidebar">
    <div class="mm-sidebar-brand">
        <a href="<?= e(url('/dashboard')) ?>" class="mm-brand-link">
            <span class="mm-brand-mark">
                <i data-lucide="brain-circuit" style="width:18px;height:18px;"></i>
            </span>
            <span class="mm-brand-text">MeetMind <span style="color:var(--mm-primary);">AI</span></span>
        </a>
        <button id="mmSidebarCollapseBtn" type="button" class="btn-mm-icon d-none d-lg-inline-flex" title="Toggle Sidebar" style="width:30px;height:30px;">
            <i data-lucide="panel-left-close" style="width:16px;height:16px;"></i>
        </button>
    </div>

    <!-- Organization Switcher -->
    <div class="mm-org-switcher dropdown">
        <button class="mm-org-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="d-flex align-items-center gap-2 min-width-0">
                <span class="mm-avatar mm-avatar-sm" style="background:#0F172A;border-radius:7px;">AL</span>
                <div class="mm-org-meta text-truncate">
                    <div class="fw-semibold text-truncate" style="font-size:12.5px;"><?= e($user['organization']) ?></div>
                    <div style="font-size:11px;color:var(--mm-text-secondary);">Enterprise · 64 seats</div>
                </div>
            </div>
            <i data-lucide="chevrons-up-down" class="mm-org-chevron" style="width:14px;height:14px;color:var(--mm-text-secondary);"></i>
        </button>
        <ul class="dropdown-menu w-100">
            <li><h6 class="dropdown-header">Switch Organization</h6></li>
            <li><a class="dropdown-item active" href="<?= e(url('/dashboard')) ?>"><span class="mm-badge mm-badge-primary">Current</span> Acme Labs Inc.</a></li>
            <li><a class="dropdown-item" href="#" onclick="MeetMind.toast('Switched workspace to Nova Design Studio','success');return false;">Nova Design Studio</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= e(url('/settings?tab=profile')) ?>"><i data-lucide="building-2" style="width:15px;height:15px;"></i> Organization Info</a></li>
        </ul>
    </div>

    <nav class="mm-sidebar-nav" aria-label="Workspace Navigation">
        <?php foreach ($navGroups as $groupName => $items): ?>
            <div class="mm-nav-group-label"><?= e($groupName) ?></div>
            <?php foreach ($items as $item): ?>
                <?php if (!$item['visible']) continue; ?>
                <?php $active = is_active($item['match']); ?>
                <a href="<?= e(url($item['url'])) ?>"
                   class="mm-nav-item <?= $active ? 'active' : '' ?>"
                   data-bs-toggle="tooltip"
                   data-bs-placement="right"
                   title="<?= e($item['label']) ?>">
                    <i data-lucide="<?= e($item['icon']) ?>" style="width:18px;height:18px;flex-shrink:0;"></i>
                    <span class="mm-nav-text"><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="mm-sidebar-footer">
        <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3" style="background:var(--mm-surface-subtle);">
            <div class="d-flex align-items-center gap-2 min-width-0">
                <span class="mm-avatar mm-avatar-sm" style="background:<?= e($user['avatar_color']) ?>;"><?= e($user['avatar_initials']) ?></span>
                <div class="mm-footer-meta text-truncate">
                    <div class="fw-semibold text-truncate" style="font-size:12.5px;"><?= e($user['name']) ?></div>
                    <div class="text-truncate" style="font-size:11px;color:var(--mm-text-secondary);"><?= e($user['role']) ?></div>
                </div>
            </div>
            <a href="<?= e(url('/logout')) ?>" class="btn-mm-icon border-0 bg-transparent" title="Logout">
                <i data-lucide="log-out" style="width:16px;height:16px;"></i>
            </a>
        </div>
    </div>
</aside>
