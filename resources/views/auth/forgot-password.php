<div class="mm-auth-card">
    <div class="mb-4">
        <div class="mm-empty-icon mb-3"><i data-lucide="key-round" style="width:22px;height:22px;"></i></div>
        <h2 class="mb-1" style="font-size:23px;">Forgot your password?</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Enter your work email to generate a secure reset link.</p>
    </div>

    <form method="POST" action="<?= e(url('/forgot-password')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-4">
            <label class="mm-label">Email Address</label>
            <input type="email" name="email" class="mm-input form-control" placeholder="name@company.com" required>
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">Send Reset Link</button>
        <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary w-100 py-2">Back to Login</a>
    </form>
</div>
