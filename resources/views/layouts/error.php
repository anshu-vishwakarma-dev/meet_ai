<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($code ?? 404) . ' — MeetMind AI') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
<div class="mm-card p-5 text-center" style="max-width:460px;">
    <div class="mm-badge mm-badge-primary mb-3">Error <?= (int) ($code ?? 404) ?></div>
    <h2 class="mb-2"><?= e($pageTitle ?? 'Page Not Found') ?></h2>
    <p class="mb-4" style="color:var(--mm-text-secondary);"><?= e($message ?? 'We could not locate that route.') ?></p>
    <a href="<?= e(url('/dashboard')) ?>" class="btn-mm-primary">Return to Dashboard</a>
</div>
</body>
</html>
