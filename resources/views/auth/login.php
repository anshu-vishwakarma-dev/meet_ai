<div class="mm-auth-card">
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 d-lg-none mb-3">
            <span class="mm-brand-mark"><i data-lucide="brain-circuit" style="width:18px;height:18px;"></i></span>
            <span class="fw-bold fs-5">MeetMind AI</span>
        </div>
        <h2 class="mb-1" style="font-size:24px;">Welcome back</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Sign in to your MeetMind AI workspace</p>
    </div>

    <form id="mmLoginForm" class="needs-validation" novalidate onsubmit="event.preventDefault(); if(this.checkValidity()){ MeetMind.toast('Signed in successfully! Redirecting...','success'); setTimeout(()=>location.href='<?= e(url('/dashboard')) ?>', 600); } this.classList.add('was-validated');">
        <div class="mb-3">
            <label class="mm-label" for="loginEmail">Email Address</label>
            <input type="email" id="loginEmail" class="mm-input form-control" value="aarav.mehta@acmelabs.io" required>
            <div class="invalid-feedback">Please enter a valid work email address.</div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="mm-label mb-0" for="loginPassword">Password</label>
                <a href="<?= e(url('/forgot-password')) ?>" style="font-size:12.5px;font-weight:600;">Forgot Password?</a>
            </div>
            <div class="input-group">
                <input type="password" id="loginPassword" class="mm-input form-control" value="MeetMind@2026" minlength="6" required>
                <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('loginPassword');i.type=i.type==='password'?'text':'password';">
                    <i data-lucide="eye" style="width:16px;height:16px;"></i>
                </button>
            </div>
            <div class="invalid-feedback">Password must be at least 6 characters.</div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="rememberMe" checked>
                <label class="form-check-label" for="rememberMe" style="font-size:13px;">Remember me for 30 days</label>
            </div>
        </div>

        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">
            <span>Sign In</span>
            <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
        </button>

        <button type="button" class="btn-mm-secondary w-100 py-2 mb-4" onclick="MeetMind.toast('Google SSO flow ready for Phase 12','primary'); setTimeout(()=>location.href='<?= e(url('/dashboard')) ?>', 700);">
            <svg width="17" height="17" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.5 3.9-5.4 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.5 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/></svg>
            <span>Continue with Google</span>
        </button>
    </form>

    <div class="text-center" style="font-size:13px;color:var(--mm-text-secondary);">
        Don’t have an account? <a href="<?= e(url('/register')) ?>" class="fw-semibold">Create Account</a>
    </div>
    <div class="text-center mt-2" style="font-size:12px;">
        <a href="<?= e(url('/accept-invitation')) ?>" style="color:var(--mm-text-secondary);">Preview Organization Invitation</a> ·
        <a href="<?= e(url('/verify-email')) ?>" style="color:var(--mm-text-secondary);">Email Verification</a>
    </div>
</div>
