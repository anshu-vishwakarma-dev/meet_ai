<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Auth') . ' — MeetMind AI') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/auth.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="mm-auth-shell">
    <div class="mm-auth-brand-pane">
        <div class="d-flex align-items-center gap-2">
            <span class="mm-brand-mark" style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#5146E5,#8B5CF6);display:inline-flex;align-items:center;justify-content:center;">
                <i data-lucide="brain-circuit" style="width:20px;height:20px;color:#fff;"></i>
            </span>
            <span style="font-family:Manrope,sans-serif;font-weight:800;font-size:20px;">MeetMind AI</span>
        </div>

        <div class="position-relative" style="z-index:2;max-width:460px;">
            <span class="badge rounded-pill mb-3 px-3 py-2" style="background:rgba(139,92,246,0.22);color:#DDD6FE;font-weight:600;">
                Meet. Discuss. Understand. Execute.
            </span>
            <h2 class="text-white mb-3" style="font-size:34px;line-height:1.2;">Turn every conversation into structured execution.</h2>
            <p style="color:#CBD5E1;font-size:15px;">HD video conferencing paired with real-time transcription, executive AI summaries, and verified team action items.</p>

            <div class="mt-4 p-3 rounded-4" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i data-lucide="sparkles" style="width:16px;height:16px;color:#A78BFA;"></i>
                    <span class="fw-semibold" style="font-size:13px;">LiveKit + Gemini Powered</span>
                </div>
                <div style="font-size:12.5px;color:#E2E8F0;">Real-time WebRTC meetings, live transcription, AI executive summaries, and team task execution.</div>
            </div>
        </div>

        <div style="font-size:12.5px;color:#94A3B8;">
            © <?= date('Y') ?> MeetMind AI · Enterprise Video & Meeting Intelligence
        </div>
    </div>

    <div class="mm-auth-form-pane">
        <?= $content ?>
    </div>
</div>
<?php \App\Helpers\View::partial('components/toast'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
