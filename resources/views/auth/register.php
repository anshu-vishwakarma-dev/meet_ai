<div class="mm-auth-card">
    <div class="mb-4">
        <h2 class="mb-1" style="font-size:24px;">Create your workspace</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Start hosting AI-powered meetings in seconds</p>
    </div>

    <form method="POST" action="<?= e(url('/register')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="mm-label">Full Name</label>
            <input type="text" name="name" class="mm-input form-control" placeholder="Your full name" required>
        </div>
        <div class="mb-3">
            <label class="mm-label">Work Email</label>
            <input type="email" name="email" class="mm-input form-control" placeholder="name@company.com" required>
        </div>
        <div class="mb-3">
            <label class="mm-label">Company / Organization Name</label>
            <input type="text" name="company" class="mm-input form-control" placeholder="Your workspace name" required>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-sm-6">
                <label class="mm-label">Password</label>
                <input type="password" name="password" class="mm-input form-control" minlength="8" required>
            </div>
            <div class="col-sm-6">
                <label class="mm-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="mm-input form-control" minlength="8" required>
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="termsCheck" required>
            <label class="form-check-label" for="termsCheck" style="font-size:12.5px;">
                I agree to the Terms & Conditions and Privacy Policy.
            </label>
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">Create Account</button>
        <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary w-100 py-2">Back to Login</a>
    </form>
</div>
