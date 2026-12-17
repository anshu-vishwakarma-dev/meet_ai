window.AiNotesUI = (() => {
    function toggleEditSummary() {
        document.getElementById('mmSummaryEditorWrap')?.classList.toggle('d-none');
        document.getElementById('mmSummaryText')?.classList.toggle('d-none');
    }

    async function saveSummary(meetingId) {
        const val = document.getElementById('mmSummaryTextarea')?.value.trim();
        if (!val) return;
        try {
            await MeetMind.api(`${window.MM_BASE || ''}/ai-notes/update-summary`, { meeting_id: meetingId, summary: val });
            document.getElementById('mmSummaryText').textContent = val;
            toggleEditSummary();
            MeetMind.toast('AI Summary saved to MySQL', 'success');
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    }

    async function generateSummary(meetingCode) {
        try {
            MeetMind.toast('Generating AI Summary...', 'primary');
            await MeetMind.api(`${window.MM_BASE || ''}/ai-notes/generate`, { meeting_code: meetingCode });
            location.reload();
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    }

    async function approveAction(btn, meetingId, ai) {
        try {
            await MeetMind.api(`${window.MM_BASE || ''}/ai-notes/approve-action`, {
                meeting_id: meetingId,
                title: ai.title,
                assignee: ai.assignee,
                priority: ai.priority || 'Medium',
            });
            btn.outerHTML = '<span class="mm-badge mm-badge-success">Added to Tasks</span>';
            MeetMind.toast('Task created in MySQL!', 'success');
        } catch (e) {
            MeetMind.toast(e.message, 'danger');
        }
    }

    function copySummary() {
        const text = document.getElementById('mmSummaryText')?.textContent || '';
        MeetMind.copyText(text, 'Executive summary copied!');
    }

    function exportDocx() {
        const content = document.getElementById('mmAiSummaryPrintable')?.innerHTML || '';
        const blob = new Blob([`<html><body>${content}</body></html>`], { type: 'application/msword' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'MeetMind-AI-Summary.doc';
        link.click();
        MeetMind.toast('Exported AI Summary as DOCX', 'success');
    }

    return { toggleEditSummary, saveSummary, generateSummary, approveAction, copySummary, exportDocx };
})();
