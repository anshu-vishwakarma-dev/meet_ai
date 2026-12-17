<?php
$user = current_user();
$pageScripts = ['js/dashboard.js'];
?>
<!-- Dashboard Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h2 id="mmGreetingHeading" style="font-size:24px;">Good Afternoon, <?= e($user['name']) ?></h2>
            <span class="mm-badge mm-badge-ai"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> AI Ready</span>
        </div>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">
            <?= date('l, F j, Y') ?> · <?= e($user['organization']) ?> Workspace
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" id="mmToggleSkeletonBtn" class="btn-mm-secondary" title="Preview Skeleton Loaders">
            <i data-lucide="loader" style="width:15px;height:15px;"></i>
            <span class="d-none d-md-inline">Skeleton State</span>
        </button>
        <a href="<?= e(url('/meetings/create')) ?>" class="btn-mm-secondary">
            <i data-lucide="calendar-plus" style="width:16px;height:16px;"></i>
            <span>Schedule Meeting</span>
        </a>
        <a href="<?= e(url('/meetings/instant')) ?>" class="btn-mm-primary">
            <i data-lucide="video" style="width:16px;height:16px;"></i>
            <span>Start Instant Meeting</span>
        </a>
    </div>
</div>

<!-- Skeleton Preview Container (hidden by default) -->
<div id="mmDashboardSkeleton" class="d-none mb-4">
    <div class="row g-3">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="col-sm-6 col-xl-3">
                <div class="mm-stat-card">
                    <div class="mm-skeleton" style="width:40px;height:40px;border-radius:10px;"></div>
                    <div class="mm-skeleton" style="width:55%;height:14px;"></div>
                    <div class="mm-skeleton" style="width:40%;height:26px;"></div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- 4 Statistics Cards -->
<div id="mmDashboardRealStats" class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="mm-stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="mm-stat-icon" style="background:var(--mm-primary-soft);color:var(--mm-primary);">
                    <i data-lucide="video" style="width:20px;height:20px;"></i>
                </div>
                <span class="mm-badge mm-badge-success"><?= (int) $stats['total_meetings'] ?> total</span>
            </div>
            <div>
                <div style="color:var(--mm-text-secondary);font-size:12.5px;font-weight:600;">Total Meetings</div>
                <div class="mm-stat-value mt-1"><?= (int) $stats['total_meetings'] ?></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mm-stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="mm-stat-icon" style="background:rgba(14,165,233,0.12);color:#0EA5E9;">
                    <i data-lucide="clock" style="width:20px;height:20px;"></i>
                </div>
                <span class="mm-badge mm-badge-primary">LiveKit tracked</span>
            </div>
            <div>
                <div style="color:var(--mm-text-secondary);font-size:12.5px;font-weight:600;">Meeting Hours</div>
                <div class="mm-stat-value mt-1"><?= e((string) $stats['meeting_hours']) ?> <span style="font-size:14px;font-weight:600;color:var(--mm-text-secondary);">hrs</span></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mm-stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="mm-stat-icon" style="background:var(--mm-ai-soft);color:var(--mm-ai);">
                    <i data-lucide="sparkles" style="width:20px;height:20px;"></i>
                </div>
                <?php $cov = $stats['total_meetings'] > 0 ? round(($stats['ai_summaries'] / $stats['total_meetings']) * 100) : 0; ?>
                <span class="mm-badge mm-badge-ai"><?= (int) $cov ?>% coverage</span>
            </div>
            <div>
                <div style="color:var(--mm-text-secondary);font-size:12.5px;font-weight:600;">AI Summaries</div>
                <div class="mm-stat-value mt-1"><?= (int) $stats['ai_summaries'] ?></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mm-stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="mm-stat-icon" style="background:var(--mm-warning-soft);color:#D97706;">
                    <i data-lucide="check-square" style="width:20px;height:20px;"></i>
                </div>
                <span class="mm-badge mm-badge-warning"><?= (int) $stats['pending_tasks'] ?> open</span>
            </div>
            <div>
                <div style="color:var(--mm-text-secondary);font-size:12.5px;font-weight:600;">Pending Tasks</div>
                <div class="mm-stat-value mt-1"><?= (int) $stats['pending_tasks'] ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="<?= e(url('/meetings/instant')) ?>" class="mm-quick-tile">
            <span class="mm-stat-icon" style="background:var(--mm-primary-soft);color:var(--mm-primary);"><i data-lucide="zap" style="width:18px;height:18px;"></i></span>
            <div>
                <div class="fw-semibold">Start Instant Meeting</div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Launch room & copy invite</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= e(url('/meetings/create')) ?>" class="mm-quick-tile">
            <span class="mm-stat-icon" style="background:var(--mm-success-soft);color:var(--mm-success);"><i data-lucide="calendar" style="width:18px;height:18px;"></i></span>
            <div>
                <div class="fw-semibold">Schedule Meeting</div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Set agenda & AI settings</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= e(url('/team')) ?>" class="mm-quick-tile">
            <span class="mm-stat-icon" style="background:var(--mm-ai-soft);color:var(--mm-ai);"><i data-lucide="user-plus" style="width:18px;height:18px;"></i></span>
            <div>
                <div class="fw-semibold">Invite Team Member</div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Manage workspace roles</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= e(url('/library')) ?>" class="mm-quick-tile">
            <span class="mm-stat-icon" style="background:rgba(15,23,42,0.08);color:var(--mm-text);"><i data-lucide="history" style="width:18px;height:18px;"></i></span>
            <div>
                <div class="fw-semibold">View Meeting History</div>
                <div style="font-size:12px;color:var(--mm-text-secondary);">Recordings & AI archive</div>
            </div>
        </a>
    </div>
</div>

<!-- Main Grid: Upcoming Meetings + Activity Chart -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="mm-card h-100">
            <div class="mm-card-header">
                <div>
                    <h5 style="font-size:15.5px;">Upcoming & Live Meetings</h5>
                    <div style="font-size:12px;color:var(--mm-text-secondary);">Join directly or manage scheduled sessions</div>
                </div>
                <a href="<?= e(url('/meetings')) ?>" class="btn-mm-secondary btn-sm">View all</a>
            </div>
            <div class="mm-card-body p-0">
                <div class="divide-y">
                    <?php foreach ($upcomingMeetings as $m): ?>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3 border-bottom" style="border-color:var(--mm-border) !important;">
                            <div class="min-width-0 flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <a href="<?= e(url('/meetings/show?id=' . $m['id'])) ?>" class="fw-semibold text-truncate" style="color:var(--mm-text);font-size:14px;"><?= e($m['title']) ?></a>
                                    <?php if ($m['status'] === 'In Progress'): ?>
                                        <span class="mm-badge mm-badge-success"><span class="rounded-circle bg-success d-inline-block" style="width:6px;height:6px;"></span> Live Now</span>
                                    <?php else: ?>
                                        <span class="mm-badge mm-badge-primary">Upcoming</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-3" style="font-size:12px;color:var(--mm-text-secondary);">
                                    <span><i data-lucide="clock" style="width:13px;height:13px;"></i> <?= e($m['date']) ?> · <?= e($m['time']) ?></span>
                                    <span><i data-lucide="user" style="width:13px;height:13px;"></i> Host: <?= e($m['host']) ?></span>
                                    <span><i data-lucide="users" style="width:13px;height:13px;"></i> <?= (int) $m['participant_count'] ?> participants</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn-mm-icon" title="Copy Invite Link" onclick="MeetMind.copyText('<?= e($m['invite_link']) ?>', 'Invite link copied!')">
                                    <i data-lucide="link" style="width:15px;height:15px;"></i>
                                </button>
                                <a href="<?= e(url('/meeting-room/prejoin?id=' . $m['id'])) ?>" class="btn-mm-primary btn-sm">
                                    <i data-lucide="video" style="width:14px;height:14px;"></i> Join
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($upcomingMeetings)): ?>
                        <div class="p-4 text-center" style="color:var(--mm-text-secondary);font-size:13px;">
                            No upcoming meetings scheduled. <a href="<?= e(url('/meetings/create')) ?>" class="fw-semibold">Schedule one now</a> or <a href="<?= e(url('/meetings/instant')) ?>" class="fw-semibold">Start Instant Meeting</a>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="mm-card h-100">
            <div class="mm-card-header">
                <div>
                    <h5 style="font-size:15.5px;">Weekly Meeting Cadence</h5>
                    <div style="font-size:12px;color:var(--mm-text-secondary);">Meetings hosted vs AI summaries generated</div>
                </div>
                <a href="<?= e(url('/reports')) ?>" class="btn-mm-secondary btn-sm">Analytics</a>
            </div>
            <div class="mm-card-body">
                <div style="height:230px;">
                    <canvas id="mmDashboardWeeklyChart"
                            data-meetings='<?= e(json_encode($weeklyMeetings)) ?>'
                            data-summaries='<?= e(json_encode($weeklySummaries)) ?>'></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AI Insights + Recent Meetings + Activity Timeline -->
<div class="row g-4">
    <!-- AI Insights -->
    <div class="col-lg-5">
        <div class="mm-card h-100">
            <div class="mm-card-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="mm-avatar mm-avatar-sm" style="background:var(--mm-ai-soft);color:var(--mm-ai);"><i data-lucide="sparkles" style="width:15px;height:15px;"></i></span>
                    <div>
                        <h5 style="font-size:15.5px;">AI Insights</h5>
                        <div style="font-size:12px;color:var(--mm-text-secondary);">Extracted from recent workspace calls</div>
                    </div>
                </div>
                <a href="<?= e(url('/ai-notes')) ?>" class="btn-mm-ai btn-sm">Open Notes</a>
            </div>
            <div class="mm-card-body d-grid gap-3">
                <div class="p-3 rounded-3" style="background:var(--mm-surface-subtle);border:1px solid var(--mm-border);">
                    <div class="fw-semibold mb-1 d-flex align-items-center gap-2" style="font-size:13px;">
                        <i data-lucide="gavel" style="width:14px;height:14px;color:var(--mm-primary);"></i> Important Decisions
                    </div>
                    <ul class="mb-0 ps-3" style="font-size:12.5px;color:var(--mm-text-secondary);">
                        <?php foreach (array_slice($decisions, 0, 3) as $dec): ?>
                            <li><?= e($dec) ?></li>
                        <?php endforeach; ?>
                        <?php if (empty($decisions)): ?>
                            <li>No AI decisions recorded yet. Run AI summary on a completed meeting.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="p-3 rounded-3" style="background:var(--mm-surface-subtle);border:1px solid var(--mm-border);">
                    <div class="fw-semibold mb-1 d-flex align-items-center gap-2" style="font-size:13px;">
                        <i data-lucide="list-todo" style="width:14px;height:14px;color:var(--mm-warning);"></i> Pending Action Items
                    </div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size:12.5px;">
                        <span><?= (int) $stats['pending_tasks'] ?> tasks awaiting review or completion</span>
                        <a href="<?= e(url('/tasks')) ?>" class="fw-semibold">Review →</a>
                    </div>
                </div>

                <div class="p-3 rounded-3" style="background:var(--mm-ai-soft);border:1px solid rgba(139,92,246,0.2);">
                    <div class="fw-semibold mb-1 d-flex align-items-center gap-2" style="font-size:13px;color:var(--mm-ai);">
                        <i data-lucide="lightbulb" style="width:14px;height:14px;"></i> AI Tip
                    </div>
                    <div style="font-size:12.5px;color:var(--mm-text);">
                        <?= $stats['ai_summaries'] > 0
                            ? 'Ask questions across all your meetings anytime in <a href="' . e(url('/library')) . '" class="fw-semibold">Meeting Library AI Search</a>.'
                            : 'Start an instant meeting and enable Live Captions to generate your first Gemini summary in <a href="' . e(url('/settings?tab=ai')) . '" class="fw-semibold">AI Settings</a>.' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Meetings -->
    <div class="col-lg-4">
        <div class="mm-card h-100">
            <div class="mm-card-header">
                <h5 style="font-size:15.5px;">Recent Meetings</h5>
                <a href="<?= e(url('/meetings?tab=completed')) ?>" style="font-size:12.5px;font-weight:600;">See all</a>
            </div>
            <div class="mm-card-body p-0">
                <?php foreach ($recentMeetings as $rm): ?>
                    <div class="px-4 py-3 border-bottom" style="border-color:var(--mm-border) !important;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-semibold" style="font-size:13.5px;"><?= e($rm['title']) ?></div>
                            <span class="mm-badge mm-badge-ai"><?= e($rm['ai_summary_status']) ?></span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span style="font-size:12px;color:var(--mm-text-secondary);">
                                <?= e($rm['date']) ?> · <?= e($rm['duration']) ?> · <?= (int) $rm['participant_count'] ?> people
                            </span>
                            <a href="<?= e(url('/ai-notes?id=' . $rm['id'])) ?>" class="btn-mm-secondary btn-sm py-1 px-2" style="font-size:12px;">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recentMeetings)): ?>
                    <div class="p-4 text-center" style="color:var(--mm-text-secondary);font-size:13px;">
                        No completed meetings yet. Completed calls will appear here with AI summaries.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Activity Timeline -->
    <div class="col-lg-3">
        <div class="mm-card h-100">
            <div class="mm-card-header">
                <h5 style="font-size:15.5px;">Activity Timeline</h5>
            </div>
            <div class="mm-card-body d-grid gap-3">
                <?php foreach ($activities as $act): ?>
                    <div class="d-flex align-items-start gap-2">
                        <span class="mm-avatar mm-avatar-sm" style="background:var(--mm-primary-soft);color:var(--mm-primary);">
                            <i data-lucide="activity" style="width:14px;height:14px;"></i>
                        </span>
                        <div class="min-width-0">
                            <div class="fw-semibold" style="font-size:12.5px;"><?= e($act['category']) ?></div>
                            <div style="font-size:11.5px;color:var(--mm-text-secondary);"><?= e($act['detail']) ?></div>
                            <div style="font-size:11px;color:var(--mm-text-secondary);" class="mt-1"><?= e(time_ago($act['created_at'])) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($activities)): ?>
                    <div style="font-size:12.5px;color:var(--mm-text-secondary);">No workspace activity recorded yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
