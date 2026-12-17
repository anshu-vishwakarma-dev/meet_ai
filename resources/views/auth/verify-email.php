<div class="mm-auth-card text-center">
    <div class="mm-empty-icon mb-3"><i data-lucide="mail-check" style="width:24px;height:24px;"></i></div>
    <h2 class="mb-2" style="font-size:23px;">Verify your email</h2>
    <p style="color:var(--mm-text-secondary);font-size:13.5px;" class="mb-4">
        Enter the verification code sent to <strong><?= e($email ?: 'your work email') ?></strong> to activate your MeetMind AI workspace.
    </p>
    <form method="POST" action="<?= e(url('/verify-email')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <input type="text" name="code" class="mm-input text-center fw-bold fs-5" maxlength="6" placeholder="000000" required style="letter-spacing:0.35em;">
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">Verify & Enter Workspace</button>
    </form>
</div>
