<div class="mm-auth-card">
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 d-lg-none mb-3">
            <span class="mm-brand-mark"><i data-lucide="brain-circuit" style="width:18px;height:18px;"></i></span>
            <span class="fw-bold fs-5">MeetMind AI</span>
        </div>
        <h2 class="mb-1" style="font-size:24px;">Welcome back</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Sign in to your MeetMind AI workspace</p>
    </div>

    <form method="POST" action="<?= e(url('/login')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="mm-label" for="loginEmail">Email Address</label>
            <input type="email" name="email" id="loginEmail" class="mm-input form-control" placeholder="name@company.com" required>
            <div class="invalid-feedback">Please enter a valid work email address.</div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="mm-label mb-0" for="loginPassword">Password</label>
                <a href="<?= e(url('/forgot-password')) ?>" style="font-size:12.5px;font-weight:600;">Forgot Password?</a>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="loginPassword" class="mm-input form-control" placeholder="Enter your password" minlength="6" required>
                <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('loginPassword');i.type=i.type==='password'?'text':'password';">
                    <i data-lucide="eye" style="width:16px;height:16px;"></i>
                </button>
            </div>
            <div class="invalid-feedback">Password must be at least 6 characters.</div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked>
                <label class="form-check-label" for="rememberMe" style="font-size:13px;">Remember me for 30 days</label>
            </div>
        </div>

        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">
            <span>Sign In</span>
            <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
        </button>
    </form>

    <div class="text-center" style="font-size:13px;color:var(--mm-text-secondary);">
        Don’t have an account? <a href="<?= e(url('/register')) ?>" class="fw-semibold">Create Account</a>
    </div>
</div>
