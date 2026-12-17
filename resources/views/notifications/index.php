<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Notifications</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Stay updated on meeting invites, AI summaries, and assigned tasks</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn-mm-secondary" onclick="MeetMind.api('<?= e(url('/notifications/mark-all-read')) ?>').then(()=>location.reload()).catch(e=>MeetMind.toast(e.message,'danger'))">Mark All as Read</button>
        <a href="<?= e(url('/settings?tab=notifications')) ?>" class="btn-mm-primary">Preferences</a>
    </div>
</div>

<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap gap-2" style="border-color:var(--mm-border) !important;">
        <select id="notifTypeFilter" class="mm-select" style="max-width:240px;" onchange="document.querySelectorAll('.notif-item').forEach(el=>el.classList.toggle('d-none', this.value && el.dataset.type!==this.value))">
            <option value="">All Notification Types</option>
            <option>Meeting Invitation</option>
            <option>AI Summary Generated</option>
            <option>Task Assigned</option>
            <option>Organization Invitation</option>
        </select>
    </div>
    <div class="divide-y">
        <?php foreach ($notifications as $n): ?>
            <div class="notif-item d-flex align-items-start justify-content-between gap-3 p-3 border-bottom" data-type="<?= e($n['type']) ?>" style="border-color:var(--mm-border) !important;">
                <div class="d-flex align-items-start gap-3">
                    <span class="mm-avatar" style="background:<?= e($n['color']) ?>18;color:<?= e($n['color']) ?>;">
                        <i data-lucide="<?= e($n['icon']) ?>" style="width:16px;height:16px;"></i>
                    </span>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="mm-badge mm-badge-neutral"><?= e($n['type']) ?></span>
                            <?php if (!(int) $n['is_read']): ?>
                                <span class="notif-unread-dot rounded-circle bg-primary d-inline-block" style="width:8px;height:8px;"></span>
                            <?php endif; ?>
                        </div>
                        <div class="fw-semibold mt-1"><?= e($n['title']) ?></div>
                        <div style="font-size:13px;color:var(--mm-text-secondary);"><?= e($n['body']) ?></div>
                        <div style="font-size:11.5px;color:var(--mm-text-secondary);" class="mt-1"><?= e(time_ago($n['created_at'])) ?></div>
                    </div>
                </div>
                <a href="<?= e(url($n['action_url'])) ?>" class="btn-mm-secondary btn-sm">Open</a>
            </div>
        <?php endforeach; ?>
        <?php if (empty($notifications)): ?>
            <?php \App\Helpers\View::partial('components/empty-state', ['title' => 'All caught up!', 'message' => 'No notifications in your inbox right now.']); ?>
        <?php endif; ?>
    </div>
</div>
