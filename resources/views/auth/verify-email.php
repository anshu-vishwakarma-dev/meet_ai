<div class="mm-auth-card text-center">
    <div class="mm-empty-icon mb-3"><i data-lucide="mail-check" style="width:24px;height:24px;"></i></div>
    <h2 class="mb-2" style="font-size:23px;">Verify your email</h2>
    <p style="color:var(--mm-text-secondary);font-size:13.5px;" class="mb-4">
        We sent a 6-digit verification code to <strong>aarav.mehta@acmelabs.io</strong>. Enter it below to activate your MeetMind AI workspace.
    </p>
    <form onsubmit="event.preventDefault(); MeetMind.toast('Email verified! Welcome to MeetMind AI.','success'); setTimeout(()=>location.href='<?= e(url('/dashboard')) ?>', 700);">
        <div class="mb-3">
            <input type="text" class="mm-input text-center fw-bold fs-5" maxlength="6" placeholder="4 8 2 9 1 0" value="482910" required style="letter-spacing:0.35em;">
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-3">Verify & Enter Workspace</button>
    </form>
    <button type="button" class="btn btn-link btn-sm text-decoration-none" onclick="MeetMind.toast('Verification email resent!','success')">Resend verification email</button>
</div>
