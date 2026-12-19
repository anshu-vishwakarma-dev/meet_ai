<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 style="font-size:22px;">Meeting Library & AI Search</h2>
        <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Search recordings, summaries, transcripts, and ask AI across authorized organization meetings</p>
    </div>
</div>

<!-- AI Search Interface -->
<div class="mm-card p-4 mb-4" style="border-color:rgba(139,92,246,0.35);background:linear-gradient(135deg, var(--mm-card), var(--mm-ai-soft));">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i data-lucide="sparkles" style="width:18px;height:18px;color:var(--mm-ai);"></i>
        <h5 style="font-size:16px;">Ask MeetMind AI</h5>
        <span class="mm-badge mm-badge-ai">MySQL + Gemini Scoped</span>
    </div>
    <form class="d-flex flex-wrap gap-2 mb-3" onsubmit="event.preventDefault(); runAiLibrarySearch();">
        <input type="text" id="libAiQuery" class="mm-input flex-grow-1" placeholder="Ask anything across your authorized meetings...">
        <button type="submit" class="btn-mm-ai px-4">Ask AI</button>
    </form>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('Summarize our recent meetings')">Summarize recent meetings</button>
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('Which tasks are still pending?')">Pending tasks?</button>
        <button type="button" class="btn-mm-secondary btn-sm" onclick="setAiPrompt('What key decisions were made?')">Key decisions?</button>
    </div>
    <div id="libAiAnswer" class="p-3 rounded-3 border" style="background:var(--mm-card);border-color:var(--mm-border) !important;font-size:13.5px;white-space:pre-line;">
        Ask a question above to query authorized summaries and tasks from MySQL.
    </div>
</div>

<!-- Library Filter & Items -->
<div class="mm-card">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--mm-border) !important;">
        <div class="d-flex flex-wrap gap-2">
            <input type="search" id="libSearch" class="mm-input" style="max-width:260px;" value="<?= e((string) ($_GET['q'] ?? '')) ?>" placeholder="Filter by title or host...">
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
                    <th>Intelligence</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Duration</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="lib-row"
                        data-dept="<?= e($item['department'] ?? '') ?>"
                        data-archived="<?= $item['is_archived'] ? 'archived' : 'active' ?>"
                        data-search="<?= e(strtolower($item['title'] . ' ' . $item['host_name'] . ' ' . $item['meeting_code'])) ?>">
                        <td>
                            <div class="fw-semibold"><?= e($item['title']) ?></div>
                            <div style="font-size:12px;color:var(--mm-text-secondary);"><?= e($item['meeting_code']) ?> · Host: <?= e($item['host_name']) ?> · <?= (int) $item['participant_count'] ?> participants</div>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <span class="mm-badge <?= $item['has_summary'] ? 'mm-badge-ai' : 'mm-badge-neutral' ?>"><?= $item['has_summary'] ? 'AI Summary' : 'No Summary' ?></span>
                                <span class="mm-badge mm-badge-primary"><?= (int) $item['transcript_count'] ?> lines</span>
                            </div>
                        </td>
                        <td><?= e($item['department'] ?: 'General') ?></td>
                        <td><?= e($item['meeting_date']) ?></td>
                        <td style="font-size:12.5px;color:var(--mm-text-secondary);"><?= (int) $item['duration_minutes'] ?> min</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= e(url('/ai-notes?id=' . $item['meeting_code'])) ?>" class="btn-mm-secondary btn-sm py-1 px-2">Notes</a>
                                <a href="<?= e(url('/transcripts?id=' . $item['meeting_code'])) ?>" class="btn-mm-secondary btn-sm py-1 px-2">Transcript</a>
                                <button type="button" class="btn-mm-icon" style="width:30px;height:30px;" title="Toggle Archive" onclick="toggleArchive('<?= e($item['meeting_code']) ?>')">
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
async function runAiLibrarySearch() {
    const q = document.getElementById('libAiQuery').value.trim();
    const box = document.getElementById('libAiAnswer');
    if (!q || !box) return;
    box.textContent = 'Querying authorized workspace meetings...';
    try {
        const res = await MeetMind.api('<?= e(url('/library/ai-search')) ?>', { query: q });
        box.textContent = res.answer;
    } catch (e) {
        box.textContent = e.message;
    }
}
async function toggleArchive(code) {
    try {
        await MeetMind.api('<?= e(url('/library/archive')) ?>', { meeting_code: code });
        location.reload();
    } catch (e) { MeetMind.toast(e.message, 'danger'); }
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
