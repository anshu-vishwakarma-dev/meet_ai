<div class="mm-auth-card">
    <div class="text-center mb-4">
        <span class="mm-badge mm-badge-ai mb-2">Workspace Invitation</span>
        <h2 class="mb-1" style="font-size:22px;"><?= e($invite ? 'Join ' . $invite['org_name'] : 'Organization Invitation') ?></h2>
        <?php if ($invite): ?>
            <p style="color:var(--mm-text-secondary);font-size:13.5px;">You were invited as <strong><?= e($invite['role']) ?> · <?= e($invite['department'] ?: 'General') ?></strong>.</p>
        <?php else: ?>
            <p style="color:var(--mm-text-secondary);font-size:13.5px;">This invitation link is missing or already accepted.</p>
        <?php endif; ?>
    </div>

    <?php if ($invite): ?>
    <form method="POST" action="<?= e(url('/accept-invitation')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
        <div class="mb-3">
            <label class="mm-label">Invited Email</label>
            <input type="email" class="mm-input" value="<?= e($invite['email']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="mm-label">Your Full Name</label>
            <input type="text" name="name" class="mm-input form-control" required>
        </div>
        <div class="mb-4">
            <label class="mm-label">Create Password</label>
            <input type="password" name="password" class="mm-input form-control" minlength="8" placeholder="Minimum 8 characters" required>
        </div>
        <button type="submit" class="btn-mm-primary w-100 py-2 mb-2">Accept Invitation & Join</button>
    </form>
    <?php endif; ?>
    <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary w-100 py-2">Sign In</a>
</div>
