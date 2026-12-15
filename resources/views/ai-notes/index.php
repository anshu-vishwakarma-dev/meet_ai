<?php $pageScripts = ['js/ai-notes.js']; ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="mm-badge mm-badge-ai"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> Gemini Meeting Intelligence</span>
            <span class="mm-badge mm-badge-neutral"><?= e($note['meeting_id']) ?></span>
        </div>
        <h2 style="font-size:22px;"><?= e($note['title']) ?></h2>
        <div style="font-size:13px;color:var(--mm-text-secondary);"><?= e($note['date']) ?> · <?= e($note['duration']) ?> · Host: <?= e($note['host']) ?></div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <select class="mm-select" style="width:auto;" onchange="location.href='<?= e(url('/ai-notes?id=')) ?>'+this.value">
            <?php foreach ($notesList as $id => $n): ?>
                <option value="<?= e($id) ?>" <?= $id === $note['meeting_id'] ? 'selected' : '' ?>><?= e($id . ' — ' . $n['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="button" class="btn-mm-secondary" onclick="AiNotesUI.copySummary()"><i data-lucide="copy" style="width:15px;height:15px;"></i> Copy</button>
        <button type="button" class="btn-mm-secondary" onclick="AiNotesUI.exportDocx()"><i data-lucide="file-down" style="width:15px;height:15px;"></i> Export DOCX</button>
        <button type="button" class="btn-mm-secondary" onclick="window.print()"><i data-lucide="printer" style="width:15px;height:15px;"></i> PDF</button>
        <button type="button" class="btn-mm-ai" data-bs-toggle="modal" data-bs-target="#mmShareSummaryModal"><i data-lucide="share-2" style="width:15px;height:15px;"></i> Share</button>
    </div>
</div>

<div class="row g-4" id="mmAiSummaryPrintable">
    <div class="col-lg-8 d-grid gap-4">
        <!-- 1. Overview & 2. Executive Summary -->
        <div class="mm-card">
            <div class="mm-card-header">
                <div class="d-flex align-items-center gap-2">
                    <h5 style="font-size:15.5px;">Executive Summary</h5>
                    <span class="mm-badge mm-badge-success"><?= e($note['sentiment']) ?></span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="mmEditSummaryBtn" class="btn-mm-secondary btn-sm" onclick="AiNotesUI.toggleEditSummary()">
                        <i data-lucide="pencil" style="width:13px;height:13px;"></i> Edit Summary
                    </button>
                    <button type="button" class="btn-mm-primary btn-sm" onclick="AiNotesUI.generateMOM()">
                        Generate MOM
                    </button>
                </div>
            </div>
            <div class="mm-card-body">
                <p id="mmSummaryText" class="mb-3" style="font-size:14.5px;line-height:1.7;"><?= e($note['executive_summary']) ?></p>
                <div id="mmSummaryEditorWrap" class="d-none mb-3">
                    <textarea id="mmSummaryTextarea" rows="4" class="mm-textarea"><?= e($note['executive_summary']) ?></textarea>
                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <button type="button" class="btn-mm-secondary btn-sm" onclick="AiNotesUI.toggleEditSummary()">Cancel</button>
                        <button type="button" class="btn-mm-primary btn-sm" onclick="AiNotesUI.saveSummary()">Save Summary</button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($note['participants'] as $p): ?>
                        <span class="mm-badge mm-badge-neutral"><?= e($p) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- 3. Main Discussion Points & 4. Key Decisions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mm-card h-100">
                    <div class="mm-card-header"><h5 style="font-size:15px;">Main Discussion Points</h5></div>
                    <div class="mm-card-body">
                        <ul class="ps-3 mb-0 d-grid gap-2" style="font-size:13.5px;">
                            <?php foreach ($note['discussion_points'] as $pt): ?>
                                <li><?= e($pt) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mm-card h-100">
                    <div class="mm-card-header"><h5 style="font-size:15px;">Key Decisions</h5></div>
                    <div class="mm-card-body">
                        <ul class="ps-3 mb-0 d-grid gap-2" style="font-size:13.5px;">
                            <?php foreach ($note['decisions'] as $dec): ?>
                                <li class="fw-medium"><?= e($dec) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. AI Action Items (Human Approval Required) -->
        <div class="mm-card">
            <div class="mm-card-header">
                <div>
                    <h5 style="font-size:15.5px;">AI-Extracted Action Items</h5>
                    <div style="font-size:12px;color:var(--mm-text-secondary);">Review & approve suggestions before assigning to workspace tasks</div>
                </div>
                <a href="<?= e(url('/tasks')) ?>" class="btn-mm-secondary btn-sm">Open Task Board</a>
            </div>
            <div class="mm-card-body d-grid gap-3">
                <?php foreach ($note['action_items'] as $ai): ?>
                    <div class="p-3 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-color:var(--mm-border) !important;">
                        <div class="flex-grow-1" style="min-width:220px;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold" style="font-size:14px;"><?= e($ai['title']) ?></span>
                                <span class="mm-badge <?= $ai['priority'] === 'High' ? 'mm-badge-danger' : 'mm-badge-warning' ?>"><?= e($ai['priority']) ?></span>
                            </div>
                            <div style="font-size:12.5px;color:var(--mm-text-secondary);"><?= e($ai['description']) ?></div>
                            <div class="mt-2" style="font-size:12px;color:var(--mm-text-secondary);">
                                Assignee: <strong><?= e($ai['assignee']) ?></strong> · Due: <?= e($ai['due']) ?> · Source: <?= e($note['meeting_id']) ?>
                            </div>
                        </div>
                        <div>
                            <button type="button" class="btn-mm-primary btn-sm" onclick="this.outerHTML='<span class=\'mm-badge mm-badge-success\'><i data-lucide=\'check\' style=\'width:12px;height:12px;\'></i> Converted to Task</span>'; lucide.createIcons(); MeetMind.toast('Action item approved and added to Tasks','success');">
                                <?= $ai['approved'] ? 'Convert to Task' : 'Approve & Assign' ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Follow-ups, Questions, Transcript Preview -->
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="mm-card">
            <div class="mm-card-header"><h5 style="font-size:15px;">Follow-up Suggestions</h5></div>
            <div class="mm-card-body d-grid gap-2">
                <?php foreach ($note['follow_ups'] as $fu): ?>
                    <div class="p-2 rounded-3" style="background:var(--mm-surface-subtle);font-size:13px;">
                        <?= e($fu) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mm-card">
            <div class="mm-card-header"><h5 style="font-size:15px;">Important Questions & Answers</h5></div>
            <div class="mm-card-body d-grid gap-3">
                <?php foreach ($note['questions'] as $qa): ?>
                    <div>
                        <div class="fw-semibold mb-1" style="font-size:13px;">Q: <?= e($qa['q']) ?></div>
                        <div style="font-size:12.5px;color:var(--mm-text-secondary);">A: <?= e($qa['a']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mm-card">
            <div class="mm-card-header">
                <h5 style="font-size:15px;">Transcript Snippet</h5>
                <a href="<?= e(url('/transcripts')) ?>" style="font-size:12.5px;font-weight:600;">Full Transcript →</a>
            </div>
            <div class="mm-card-body d-grid gap-2">
                <?php foreach (array_slice($transcript, 0, 3) as $t): ?>
                    <div style="font-size:12.5px;">
                        <span class="fw-semibold"><?= e($t['speaker']) ?></span>
                        <span style="color:var(--mm-text-secondary);">[<?= e($t['time']) ?>]</span>:
                        <?= e($t['text']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Share Summary Modal -->
<div class="modal fade" id="mmShareSummaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Share AI Summary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div>
                    <label class="mm-label">Shareable Link</label>
                    <div class="d-flex gap-2">
                        <input type="text" class="mm-input" value="https://app.meetmind.ai/s/<?= e($note['meeting_id']) ?>-notes" readonly>
                        <button type="button" class="btn-mm-primary" onclick="MeetMind.copyText('https://app.meetmind.ai/s/<?= e($note['meeting_id']) ?>-notes','Summary link copied!')">Copy</button>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="shareExternalToggle" checked>
                    <label class="form-check-label" for="shareExternalToggle" style="font-size:13px;">Allow read-only viewing by invited external guests</label>
                </div>
            </div>
        </div>
    </div>
</div>
