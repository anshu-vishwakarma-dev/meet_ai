<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meeting Library & AI Search</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Search recordings, summaries, transcripts, and ask AI across authorized meetings</p>
    </div>
</div>

<!-- AI Search Interface -->
<div class="mm-card p-4 mb-4" style="border-color:rgba(139,92,246,0.35);background:linear-gradient(135deg, var(--mm-card), var(--mm-ai-soft));">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i data-lucide="sparkles" style="width:18px;height:18px;color:var(--mm-ai);"></i>
        <h5 style="font-size:16px;">Ask MeetMind AI</h5>
        <span class="mm-badge mm-badge-ai">Permission-Scoped</span>
    </div>
    <form class="d-flex flex-wrap gap-2 mb-3" onsubmit="event.preventDefault(); runAiLibrarySearch();">
        <input type="text" id="libAiQuery" class="mm-input flex-grow-1" placeholder="Ask e.g. 'What decisions were made about the SOC2 compliance hub?'" value="What did we discuss in the last growth meeting?">
        <button type="submit" class="btn-mm-ai px-4">Ask AI</button>
    </form>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('What did we discuss in the last growth meeting?')">Last growth meeting?</button>
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('What decisions were made about the new project?')">Project decisions?</button>
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('Which tasks are still pending?')">Pending tasks?</button>
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('Who was assigned the compliance task?')">Who owns compliance?</button>
    </div>
    <div id="libAiAnswer" class="p-3 rounded-3 border" style="background:var(--mm-card);border-color:var(--mm-border) !important;font-size:13.5px;">
        <strong>MeetMind AI Answer (from authorized meetings MM-4810 & MM-4804):</strong>
        <p class="mb-1 mt-1">In the <strong>Weekly Growth & Enterprise Pipeline Review (Dec 14)</strong>, the team reported a 28% lift in trial-to-paid conversion (19.4%), with 34% of new workspaces coming from shared AI summary links. Key decision: ship the self-serve SOC2 Compliance Hub in v2.5 by Dec 22 (assigned to Marcus Vance).</p>
    </div>
</div>

<!-- Library Filter & Items -->
<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap gap-2">
            <input type="search" id="libSearch" class="mm-input" style="max-width:260px;" placeholder="Filter by title or participant...">
            <select id="libDeptFilter" class="mm-select" style="max-width:170px;">
                <option value="">All Departments</option>
                <option>Growth</option>
                <option>AI Research</option>
                <option>Product</option>
                <option>Engineering</option>
            </select>
            <select id="libArchiveFilter" class="mm-select" style="max-width:160px;">
                <option value="active">Active Library</option>
                <option value="archived">Archived</option>
                <option value="all">All Items</option>
            </select>
        </div>
    </div>

    <div class="mm-table-wrap">
        <table class="mm-table">
            <thead>
                <tr>
                    <th>Meeting Asset</th>
                    <th>Type</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Size / Duration</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="lib-row"
                        data-dept="<?= e($item['department']) ?>"
                        data-archived="<?= $item['archived'] ? 'archived' : 'active' ?>"
                        data-search="<?= e(strtolower($item['title'] . ' ' . $item['participants'] . ' ' . $item['type'])) ?>">
                        <td>
                            <div class="fw-semibold"><?= e($item['title']) ?></div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($item['participants']) ?></div>
                        </td>
                        <td><span class="mm-badge mm-badge-primary"><?= e($item['type']) ?></span></td>
                        <td><?= e($item['department']) ?></td>
                        <td><?= e($item['date']) ?></td>
                        <td style="font-size:12.5px;color:var(--mm-text-secondary);"><?= e($item['size']) ?> · <?= e($item['duration']) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= e(url('/ai-notes?id=' . $item['meeting_id'])) ?>" class="btn-mm-secondary btn-sm py-1 px-2">Open</a>
                                <button type="button" class="btn-mm-icon" style="width:30px;height:30px;" title="Download Authorized File" onclick="MeetMind.toast('Downloading encrypted archive for <?= e($item['meeting_id']) ?>...','success')">
                                    <i data-lucide="download" style="width:14px;height:14px;"></i>
                                </button>
                                <button type="button" class="btn-mm-icon" style="width:30px;height:30px;" title="Archive Meeting" onclick="MeetMind.toast('Updated archive status for <?= e($item['id']) ?>','primary')">
                                    <i data-lucide="archive" style="width:14px;height:14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function setAiPrompt(q) {
    document.getElementById('libAiQuery').value = q;
    runAiLibrarySearch();
}
function runAiLibrarySearch() {
    const q = document.getElementById('libAiQuery').value.trim();
    const box = document.getElementById('libAiAnswer');
    if (!q || !box) return;
    box.innerHTML = `<strong>MeetMind AI Answer for "${q}":</strong><p class="mb-0 mt-1">Based on your authorized workspace meetings (MM-4810, MM-4804, MM-4798): Marcus Vance owns the SOC2 compliance hub (due Dec 20), Elena Rostova is updating shared summary branding, and Priya Nair is deploying the 680ms diarization canary on Dec 16.</p>`;
    MeetMind.toast('AI Search completed across authorized meetings', 'success');
}
function filterLib() {
    const q = (document.getElementById('libSearch')?.value || '').trim().toLowerCase();
    const dept = document.getElementById('libDeptFilter')?.value || '';
    const arch = document.getElementById('libArchiveFilter')?.value || 'active';
    document.querySelectorAll('.lib-row').forEach(r => {
        const show = (!q || r.dataset.search.includes(q)) && (!dept || r.dataset.dept === dept) && (arch === 'all' || r.dataset.archived === arch);
        r.classList.toggle('d-none', !show);
    });
}
document.getElementById('libSearch')?.addEventListener('input', filterLib);
document.getElementById('libDeptFilter')?.addEventListener('change', filterLib);
document.getElementById('libArchiveFilter')?.addEventListener('change', filterLib);
filterLib();
</script>
