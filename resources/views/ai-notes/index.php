<?php
$pageScripts = ['js/ai-notes.js'];
$discussionPoints = json_decode((string) ($note['discussion_points_json'] ?? '[]'), true) ?: [];
$decisions = json_decode((string) ($note['decisions_json'] ?? '[]'), true) ?: [];
$followUps = json_decode((string) ($note['follow_ups_json'] ?? '[]'), true) ?: [];
$questions = json_decode((string) ($note['questions_json'] ?? '[]'), true) ?: [];
$suggestedActions = json_decode((string) ($note['suggested_actions_json'] ?? '[]'), true) ?: [];
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="mm-badge mm-badge-ai"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> Gemini Meeting Intelligence</span>
            <?php if ($note): ?>
                <span class="mm-badge mm-badge-neutral"><?= e($note['meeting_code']) ?></span>
            <?php endif; ?>
        </div>
        <h2 style="font-size:22px;"><?= e($note['title'] ?? 'No Meetings Yet') ?></h2>
        <?php if ($note): ?>
            <div style="font-size:13px;color:var(--mm-text-secondary);"><?= e($note['meeting_date']) ?> · <?= (int) $note['duration_minutes'] ?> min · Host: <?= e($note['host_name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <?php if ($meetings): ?>
        <select class="mm-select" style="width:auto;" onchange="location.href='<?= e(url('/ai-notes?id=')) ?>'+this.value">
            <?php foreach ($meetings as $m): ?>
                <option value="<?= e($m['id']) ?>" <?= ($note && $m['id'] === $note['meeting_code']) ? 'selected' : '' ?>><?= e($m['id'] . ' — ' . $m['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php endif; ?>
        <?php if ($note): ?>
            <button type="button" class="btn-mm-ai" onclick="AiNotesUI.generateSummary('<?= e($note['meeting_code']) ?>')"><i data-lucide="wand-2" style="width:15px;height:15px;"></i> Generate / Refresh AI</button>
            <?php if (empty($note['is_empty'])): ?>
                <button type="button" class="btn-mm-secondary" data-bs-toggle="modal" data-bs-target="#mmAiWaModal"><i data-lucide="message-circle" style="width:15px;height:15px;color:#16A34A;"></i> Send WhatsApp</button>
            <?php endif; ?>
            <button type="button" class="btn-mm-secondary" onclick="AiNotesUI.copySummary()"><i data-lucide="copy" style="width:15px;height:15px;"></i> Copy</button>
            <button type="button" class="btn-mm-secondary" onclick="AiNotesUI.exportDocx()"><i data-lucide="file-down" style="width:15px;height:15px;"></i> DOCX</button>
            <button type="button" class="btn-mm-secondary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> PDF</button>
        <?php endif; ?>
    </div>
</div>

<?php if (!$note): ?>
    <div class="mm-card"><?php \App\Helpers\View::partial('components/empty-state', ['title' => 'No meetings found', 'message' => 'Schedule or complete a meeting to generate AI Meeting Notes.', 'actionUrl' => '/meetings/create', 'actionLabel' => 'Schedule Meeting']); ?></div>
<?php else: ?>
<div class="row g-4" id="mmAiSummaryPrintable">
    <div class="col-lg-8 d-grid gap-4">
        <!-- Executive Summary -->
        <div class="mm-card">
            <div class="mm-card-header">
                <div class="d-flex align-items-center gap-2">
                    <h5 style="font-size:15.5px;">Executive Summary</h5>
                    <span class="mm-badge mm-badge-success"><?= e($note['sentiment'] ?: 'Ready') ?></span>
                </div>
                <?php if (empty($note['is_empty'])): ?>
                <button type="button" id="mmEditSummaryBtn" class="btn-mm-secondary btn-sm" onclick="AiNotesUI.toggleEditSummary()">
                    <i data-lucide="pencil" style="width:13px;height:13px;"></i> Edit Summary
                </button>
                <?php endif; ?>
            </div>
            <div class="mm-card-body">
                <p id="mmSummaryText" class="mb-3" style="font-size:14.5px;line-height:1.7;"><?= e($note['executive_summary']) ?></p>
                <div id="mmSummaryEditorWrap" class="d-none mb-3">
                    <textarea id="mmSummaryTextarea" rows="4" class="mm-textarea"><?= e($note['executive_summary']) ?></textarea>
                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <button type="button" class="btn-mm-secondary btn-sm" onclick="AiNotesUI.toggleEditSummary()">Cancel</button>
                        <button type="button" class="btn-mm-primary btn-sm" onclick="AiNotesUI.saveSummary(<?= (int) $note['meeting_id'] ?>)">Save Summary</button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($participants as $p): ?>
                        <span class="mm-badge mm-badge-neutral"><?= e($p) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Discussion Points & Decisions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mm-card h-100">
                    <div class="mm-card-header"><h5 style="font-size:15px;">Main Discussion Points</h5></div>
                    <div class="mm-card-body">
                        <ul class="ps-3 mb-0 d-grid gap-2" style="font-size:13.5px;">
                            <?php foreach ($discussionPoints as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?>
                            <?php if (empty($discussionPoints)): ?><li style="color:var(--mm-text-secondary);">None extracted yet.</li><?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mm-card h-100">
                    <div class="mm-card-header"><h5 style="font-size:15px;">Key Decisions</h5></div>
                    <div class="mm-card-body">
                        <ul class="ps-3 mb-0 d-grid gap-2" style="font-size:13.5px;">
                            <?php foreach ($decisions as $dec): ?><li class="fw-medium"><?= e($dec) ?></li><?php endforeach; ?>
                            <?php if (empty($decisions)): ?><li style="color:var(--mm-text-secondary);">None extracted yet.</li><?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Action Items -->
        <div class="mm-card">
            <div class="mm-card-header">
                <div>
                    <h5 style="font-size:15.5px;">AI-Extracted Action Items</h5>
                    <div style="font-size:12px;color:var(--mm-text-secondary);">Approve suggestions to create real tasks in MySQL</div>
                </div>
                <a href="<?= e(url('/tasks')) ?>" class="btn-mm-secondary btn-sm">Open Task Board</a>
            </div>
            <div class="mm-card-body d-grid gap-3">
                <?php foreach ($suggestedActions as $ai): ?>
                    <div class="p-3 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-color:var(--mm-border) !important;">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold" style="font-size:14px;"><?= e($ai['title'] ?? '') ?></span>
                                <span class="mm-badge <?= ($ai['priority'] ?? '') === 'High' ? 'mm-badge-danger' : 'mm-badge-warning' ?>"><?= e($ai['priority'] ?? 'Medium') ?></span>
                            </div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);">
                                Suggested Assignee: <strong><?= e($ai['assignee'] ?? 'Unassigned') ?></strong>
                            </div>
                        </div>
                        <button type="button" class="btn-mm-primary btn-sm" onclick='AiNotesUI.approveAction(this, <?= (int) $note['meeting_id'] ?>, <?= json_encode($ai) ?>)'>
                            Approve & Create Task
                        </button>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($suggestedActions)): ?>
                    <div style="font-size:13px;color:var(--mm-text-secondary);">No suggested actions yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="mm-card">
            <div class="mm-card-header"><h5 style="font-size:15px;">Follow-up Suggestions</h5></div>
            <div class="mm-card-body d-grid gap-2">
                <?php foreach ($followUps as $fu): ?>
                    <div class="p-2 rounded-3" style="background:var(--mm-surface-subtle);font-size:13px;"><?= e($fu) ?></div>
                <?php endforeach; ?>
                <?php if (empty($followUps)): ?><div style="font-size:13px;color:var(--mm-text-secondary);">No follow-ups yet.</div><?php endif; ?>
            </div>
        </div>

        <div class="mm-card">
            <div class="mm-card-header"><h5 style="font-size:15px;">Important Questions & Answers</h5></div>
            <div class="mm-card-body d-grid gap-3">
                <?php foreach ($questions as $qa): ?>
                    <div>
                        <div class="fw-semibold mb-1" style="font-size:13px;">Q: <?= e($qa['q'] ?? '') ?></div>
                        <div style="font-size:12.5px;color:var(--mm-text-secondary);">A: <?= e($qa['a'] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mm-card">
            <div class="mm-card-header">
                <h5 style="font-size:15px;">Transcript Snippet</h5>
                <a href="<?= e(url('/transcripts?id=' . $note['meeting_code'])) ?>" style="font-size:12.5px;font-weight:600;">Full Transcript →</a>
            </div>
            <div class="mm-card-body d-grid gap-2">
                <?php foreach (array_slice($transcript, 0, 3) as $t): ?>
                    <div style="font-size:12.5px;">
                        <span class="fw-semibold"><?= e($t['speaker_name']) ?></span>
                        <span style="color:var(--mm-text-secondary);">[<?= e($t['timestamp_label']) ?>]</span>:
                        <?= e($t['spoken_text']) ?>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($transcript)): ?>
                    <div style="font-size:12.5px;color:var(--mm-text-secondary);">No transcript lines saved for this meeting yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (empty($note['is_empty'])): ?>
<div class="modal fade" id="mmAiWaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Send AI Summary on WhatsApp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="event.preventDefault(); AiNotesUI.sendSummaryWhatsapp('<?= e($note['meeting_code']) ?>');">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="mm-label">WhatsApp Number(s)</label>
                        <input id="aiWaNumbers" type="text" class="mm-input" value="<?= e($selectedMeeting['whatsapp_numbers'] ?? (current_user()['phone'] ?? '')) ?>" placeholder="e.g., 8090910253, 9876543210">
                    </div>
                    <div>
                        <label class="mm-label">Wapzapp Channel ID (Optional)</label>
                        <input id="aiWaChannel" type="text" class="mm-input" value="<?= e($selectedMeeting['whatsapp_channel_id'] ?? '') ?>" placeholder="Leave blank for direct number only">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mm-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn-mm-primary">Send MoM on WhatsApp</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>
