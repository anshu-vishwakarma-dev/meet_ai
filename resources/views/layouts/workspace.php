<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Workspace') . ' — MeetMind AI') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>?v=2" rel="stylesheet">
    <link href="<?= e(asset('css/dashboard.css')) ?>?v=2" rel="stylesheet">
    <link href="<?= e(asset('css/responsive.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="mm-app-shell">
    <?php \App\Helpers\View::partial('components/sidebar'); ?>
    <div class="mm-main-wrapper">
        <?php \App\Helpers\View::partial('components/topbar', ['pageTitle' => $pageTitle ?? 'Workspace', 'breadcrumbs' => $breadcrumbs ?? []]); ?>
        <main class="mm-content">
            <?= $content ?>
        </main>
    </div>
</div>
<?php \App\Helpers\View::partial('components/toast'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>window.MM_BASE = <?= json_encode(base_url_prefix()) ?>;</script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php if (!empty($pageScripts)): ?>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= e(asset($script)) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
