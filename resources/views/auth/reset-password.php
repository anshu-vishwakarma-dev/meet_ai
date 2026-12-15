<div class="mm-auth-card">
    <div class="mb-4">
        <h2 class="mb-1" style="font-size:23px;">Set a new password</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Choose a strong password with at least 8 characters.</p>
    </div>

    <form class="needs-validation" novalidate onsubmit="event.preventDefault(); if(this.checkValidity()){ MeetMind.toast('Password updated successfully!','success'); setTimeout(()=>location.href='<?= e(url('/login')) ?>', 700); } this.classList.add('was-validated');">
        <div class="mb-3">
            <label class="mm-label">New Password</label>
            <input type="password" class="mm-input form-control" minlength="8" required>
        </div>
        <div class="mb-4">
            <label class="mm-label">Confirm New Password</label>
            <input type="password" class="mm-input form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">Reset Password</button>
        <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary w-100 py-2">Return to Login</a>
    </form>
</div>
