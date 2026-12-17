<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Super Admin') . ' — MeetMind AI Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>?v=2" rel="stylesheet">
    <link href="<?= e(asset('css/dashboard.css')) ?>?v=2" rel="stylesheet">
    <link href="<?= e(asset('css/responsive.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="mm-app-shell">
    <?php \App\Helpers\View::partial('components/super-admin-sidebar'); ?>
    <div class="mm-main-wrapper">
        <header class="mm-topbar">
            <div class="d-flex align-items-center gap-3">
                <button id="mmMobileMenuBtn" type="button" class="btn-mm-icon d-lg-none" aria-label="Open Menu">
                    <i data-lucide="menu" style="width:18px;height:18px;"></i>
                </button>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h1 style="font-size:17px;font-weight:700;"><?= e($pageTitle ?? 'Super Admin') ?></h1>
                        <span class="mm-badge mm-badge-ai">Platform Control</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn-mm-icon" onclick="MeetMind.toggleTheme()" title="Toggle Theme">
                    <i data-lucide="sun-moon" style="width:17px;height:17px;"></i>
                </button>
                <a href="<?= e(url('/dashboard')) ?>" class="btn-mm-secondary">
                    <i data-lucide="arrow-left-right" style="width:15px;height:15px;"></i>
                    <span class="d-none d-sm-inline">Exit to Workspace</span>
                </a>
            </div>
        </header>
        <main class="mm-content">
            <?= $content ?>
        </main>
    </div>
</div>
<?php \App\Helpers\View::partial('components/toast'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>window.MM_BASE = <?= json_encode(base_url_prefix()) ?>;</script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
