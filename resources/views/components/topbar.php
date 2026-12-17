<?php
$user = current_user();
$notifs = $user ? \App\Models\Notification::forUser((int) $user['id'], (int) $user['organization_id']) : [];
$unreadCount = count(array_filter($notifs, fn($n) => !(int) $n['is_read']));
?>
<header class="mm-topbar">
    <div class="d-flex align-items-center gap-3 min-width-0">
        <button id="mmMobileMenuBtn" type="button" class="btn-mm-icon d-lg-none" aria-label="Open Menu">
            <i data-lucide="menu" style="width:18px;height:18px;"></i>
        </button>
        <div class="min-width-0">
            <div class="d-flex align-items-center gap-2">
                <h1 style="font-size:17px;font-weight:700;" class="text-truncate"><?= e($pageTitle ?? 'Workspace') ?></h1>
            </div>
            <?php if (!empty($breadcrumbs)): ?>
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0" style="font-size:11.5px;">
                        <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                            <?php $isLast = $idx === count($breadcrumbs) - 1; ?>
                            <li class="breadcrumb-item <?= $isLast ? 'active' : '' ?>">
                                <?php if (!$isLast && !empty($crumb['url'])): ?>
                                    <a href="<?= e(url($crumb['url'])) ?>" style="color:var(--mm-text-secondary);"><?= e($crumb['label']) ?></a>
                                <?php else: ?>
                                    <span style="color:var(--mm-text-secondary);"><?= e($crumb['label']) ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="mm-topbar-search d-none d-md-block">
            <i data-lucide="search" style="width:15px;height:15px;"></i>
            <input id="mmGlobalSearchInput" type="search" class="mm-input" placeholder="Search meetings, notes, tasks...">
        </div>

        <a href="<?= e(url('/meetings/create')) ?>" class="btn-mm-primary d-none d-sm-inline-flex">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Create Meeting</span>
        </a>

        <!-- Notifications Dropdown -->
        <div class="dropdown">
            <button class="btn-mm-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                <i data-lucide="bell" style="width:17px;height:17px;"></i>
                <?php if ($unreadCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:9px;">
                        <?= $unreadCount ?>
                    </span>
                <?php endif; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0" style="width:330px;">
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom" style="border-color:var(--mm-border) !important;">
                    <span class="fw-semibold" style="font-size:13px;">Notifications</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="MeetMind.api('<?= e(url('/notifications/mark-all-read')) ?>').then(()=>location.reload()).catch(e=>MeetMind.toast(e.message,'danger'))">Mark all read</button>
                </div>
                <div style="max-height:280px;overflow-y:auto;">
                    <?php foreach (array_slice($notifs, 0, 4) as $n): ?>
                        <a href="<?= e(url($n['action_url'])) ?>" class="dropdown-item py-2 px-3 align-items-start gap-2" style="white-space:normal;">
                            <span class="mm-avatar mm-avatar-sm" style="background:<?= e($n['color']) ?>18;color:<?= e($n['color']) ?>;">
                                <i data-lucide="<?= e($n['icon']) ?>" style="width:14px;height:14px;"></i>
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold" style="font-size:12.5px;"><?= e($n['title']) ?></div>
                                <div style="font-size:11.5px;color:var(--mm-text-secondary);"><?= e(time_ago($n['created_at'])) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if (empty($notifs)): ?>
                        <div class="p-3 text-center" style="font-size:12.5px;color:var(--mm-text-secondary);">No notifications yet</div>
                    <?php endif; ?>
                </div>
                <div class="p-2 border-top text-center" style="border-color:var(--mm-border) !important;">
                    <a href="<?= e(url('/notifications')) ?>" class="fw-semibold" style="font-size:12.5px;">View all notifications</a>
                </div>
            </div>
        </div>

        <!-- Help Button -->
        <button type="button" class="btn-mm-icon d-none d-sm-inline-flex" title="Help & Shortcuts" data-bs-toggle="modal" data-bs-target="#mmHelpModal">
            <i data-lucide="help-circle" style="width:17px;height:17px;"></i>
        </button>

        <!-- Theme Switcher -->
        <button type="button" class="btn-mm-icon" onclick="MeetMind.toggleTheme()" title="Switch Light/Dark Theme">
            <i data-lucide="sun-moon" style="width:17px;height:17px;"></i>
        </button>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 p-1 rounded-pill border" style="border-color:var(--mm-border) !important;background:var(--mm-card);" type="button" data-bs-toggle="dropdown">
                <span class="mm-avatar mm-avatar-sm" style="background:<?= e($user['avatar_color']) ?>;"><?= e($user['avatar_initials']) ?></span>
                <span class="d-none d-xl-inline fw-semibold" style="font-size:13px;color:var(--mm-text);"><?= e($user['name']) ?></span>
                <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--mm-text-secondary);"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="width:240px;">
                <li class="px-3 py-2">
                    <div class="fw-semibold"><?= e($user['name']) ?></div>
                    <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($user['email']) ?></div>
                    <span class="mm-badge mm-badge-primary mt-1"><?= e($user['role']) ?></span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= e(url('/settings')) ?>"><i data-lucide="user-cog" style="width:15px;height:15px;"></i> Profile & Settings</a></li>
                <li><a class="dropdown-item" href="<?= e(url('/subscription')) ?>"><i data-lucide="credit-card" style="width:15px;height:15px;"></i> Subscription</a></li>
                <?php if (!empty($user['is_super_admin'])): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-primary fw-semibold" href="<?= e(url('/admin')) ?>"><i data-lucide="shield-check" style="width:15px;height:15px;"></i> Super Admin Portal</a></li>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= e(url('/logout')) ?>"><i data-lucide="log-out" style="width:15px;height:15px;"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</header>

<!-- Help Modal -->
<div class="modal fade" id="mmHelpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">MeetMind AI Help & Quick Guide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="color:var(--mm-text-secondary);">Need assistance with video rooms, LiveKit device permissions, or Gemini AI meeting intelligence?</p>
                <div class="d-grid gap-2">
                    <div class="p-3 rounded-3 border" style="border-color:var(--mm-border) !important;">
                        <div class="fw-semibold mb-1">Start an Instant Room</div>
                        <div style="font-size:12.5px;color:var(--mm-text-secondary);">Click <strong>Start Instant Meeting</strong> on the Dashboard to generate a secure room ID and test your camera/mic.</div>
                    </div>
                    <div class="p-3 rounded-3 border" style="border-color:var(--mm-border) !important;">
                        <div class="fw-semibold mb-1">Approve AI Action Items</div>
                        <div style="font-size:12.5px;color:var(--mm-text-secondary);">AI-suggested tasks are always editable and require human approval before assigning to teammates.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-mm-primary" data-bs-dismiss="modal">Got it</button>
            </div>
        </div>
    </div>
</div>
