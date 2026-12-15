window.AiNotesUI = (() => {
    function toggleEditSummary() {
        const text = document.getElementById('mmSummaryText');
        const wrap = document.getElementById('mmSummaryEditorWrap');
        wrap?.classList.toggle('d-none');
        text?.classList.toggle('d-none');
    }

    function saveSummary() {
        const val = document.getElementById('mmSummaryTextarea')?.value.trim();
        if (val) {
            document.getElementById('mmSummaryText').textContent = val;
        }
        toggleEditSummary();
        MeetMind.toast('AI Summary updated', 'success');
    }

    function copySummary() {
        const text = document.getElementById('mmSummaryText')?.textContent || '';
        MeetMind.copyText(text, 'Executive summary copied to clipboard!');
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

    function generateMOM() {
        MeetMind.toast('Minutes of Meeting (MOM) formatted and ready to export!', 'success');
    }

    return { toggleEditSummary, saveSummary, copySummary, exportDocx, generateMOM };
})();
