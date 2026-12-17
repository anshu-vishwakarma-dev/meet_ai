<div id="mmToastContainer" class="mm-toast-container" aria-live="polite"></div>
<?php $flashes = get_flashes(); ?>
<?php if ($flashes): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const flashes = <?= json_encode($flashes, JSON_UNESCAPED_UNICODE) ?>;
    flashes.forEach(f => {
        if (window.MeetMind) MeetMind.toast(f.message, f.type || 'primary');
    });
});
</script>
<?php endif; ?>
