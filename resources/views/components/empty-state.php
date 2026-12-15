<div class="mm-empty-state">
    <div class="mm-empty-icon">
        <i data-lucide="<?= e($icon ?? 'inbox') ?>" style="width:24px;height:24px;"></i>
    </div>
    <h5 class="mb-1"><?= e($title ?? 'No data found') ?></h5>
    <p class="mb-3" style="max-width:360px;margin:0 auto;font-size:13px;"><?= e($message ?? 'Try adjusting your search or filters.') ?></p>
    <?php if (!empty($actionUrl) && !empty($actionLabel)): ?>
        <a href="<?= e(url($actionUrl)) ?>" class="btn-mm-primary"><?= e($actionLabel) ?></a>
    <?php endif; ?>
</div>
