<?php
$adminNav = [
    ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => '/admin', 'match' => ['/admin']],
    ['label' => 'Organizations', 'icon' => 'building-2', 'url' => '/admin/organizations', 'match' => ['/admin/organizations']],
    ['label' => 'Users', 'icon' => 'users', 'url' => '/admin/users', 'match' => ['/admin/users']],
    ['label' => 'Meetings', 'icon' => 'video', 'url' => '/admin/meetings', 'match' => ['/admin/meetings']],
    ['label' => 'Subscription Plans', 'icon' => 'layers', 'url' => '/admin/plans', 'match' => ['/admin/plans']],
    ['label' => 'Payments', 'icon' => 'credit-card', 'url' => '/admin/payments', 'match' => ['/admin/payments']],
    ['label' => 'AI Usage', 'icon' => 'sparkles', 'url' => '/admin/ai-usage', 'match' => ['/admin/ai-usage']],
    ['label' => 'Storage Usage', 'icon' => 'hard-drive', 'url' => '/admin/storage', 'match' => ['/admin/storage']],
    ['label' => 'System Logs', 'icon' => 'scroll-text', 'url' => '/admin/logs', 'match' => ['/admin/logs']],
    ['label' => 'Reports', 'icon' => 'bar-chart-2', 'url' => '/admin/reports', 'match' => ['/admin/reports']],
    ['label' => 'Global Settings', 'icon' => 'sliders-horizontal', 'url' => '/admin/settings', 'match' => ['/admin/settings']],
];
?>
<div id="mmSidebarBackdrop" class="mm-sidebar-backdrop"></div>
<aside id="mmSidebar" class="mm-sidebar super-admin-sidebar">
    <div class="mm-sidebar-brand">
        <a href="<?= e(url('/admin')) ?>" class="mm-brand-link">
            <span class="mm-brand-mark">
                <i data-lucide="shield-check" style="width:18px;height:18px;"></i>
            </span>
            <span class="mm-brand-text">MeetMind <span style="color:#A78BFA;">Admin</span></span>
        </a>
        <button id="mmSidebarCollapseBtn" type="button" class="btn-mm-icon d-none d-lg-inline-flex border-secondary bg-transparent text-light" title="Toggle Sidebar" style="width:30px;height:30px;">
            <i data-lucide="panel-left-close" style="width:16px;height:16px;"></i>
        </button>
    </div>

    <nav class="mm-sidebar-nav" aria-label="Super Admin Navigation">
        <div class="mm-nav-group-label">PLATFORM CONTROL</div>
        <?php foreach ($adminNav as $item): ?>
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
    </nav>

    <div class="mm-sidebar-footer">
        <a href="<?= e(url('/dashboard')) ?>" class="btn-mm-secondary w-100 justify-content-center mb-2" style="background:#1E293B;border-color:#334155;color:#F8FAFC;">
            <i data-lucide="arrow-left-right" style="width:15px;height:15px;"></i>
            <span class="mm-nav-text">Workspace View</span>
        </a>
        <a href="<?= e(url('/logout')) ?>" class="btn-mm-secondary w-100 justify-content-center" style="background:transparent;border-color:#334155;color:#F87171;">
            <i data-lucide="log-out" style="width:15px;height:15px;"></i>
            <span class="mm-nav-text">Logout</span>
        </a>
    </div>
</aside>
