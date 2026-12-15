<div class="mm-auth-card">
    <div class="text-center mb-4">
        <span class="mm-badge mm-badge-ai mb-2">Workspace Invitation</span>
        <h2 class="mb-1" style="font-size:22px;">Join Acme Labs Inc.</h2>
        <p style="color:var(--mm-text-secondary);font-size:13.5px;">Aarav Mehta invited you to collaborate on MeetMind AI as <strong>Manager · Engineering</strong>.</p>
    </div>

    <form class="needs-validation" novalidate onsubmit="event.preventDefault(); if(this.checkValidity()){ MeetMind.toast('Invitation accepted! Joining Acme Labs Inc.','success'); setTimeout(()=>location.href='<?= e(url('/dashboard')) ?>', 700); } this.classList.add('was-validated');">
        <div class="mb-3">
            <label class="mm-label">Invited Email</label>
            <input type="email" class="mm-input" value="daniel.park@acmelabs.io" readonly>
        </div>
        <div class="mb-3">
            <label class="mm-label">Your Full Name</label>
            <input type="text" class="mm-input form-control" value="Daniel Park" required>
        </div>
        <div class="mb-4">
            <label class="mm-label">Create Password</label>
            <input type="password" class="mm-input form-control" minlength="8" placeholder="Minimum 8 characters" required>
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-2">Accept Invitation & Join</button>
        <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary w-100 py-2">Already have an account? Sign In</a>
    </form>
</div>
