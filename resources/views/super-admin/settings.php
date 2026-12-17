<?php $s = $admin['settings']; ?>
<div class="mb-4">
    <h2 style="font-size:22px;">Global Settings</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure LiveKit cluster endpoints, Gemini AI model defaults, and security rules</p>
</div>
<div class="mm-card p-4" style="max-width:680px;">
    <form method="POST" action="<?= e(url('/admin/settings/save')) ?>" class="d-grid gap-3">
        <?= csrf_field() ?>
        <div><label class="mm-label">LiveKit Server URL</label><input type="text" name="livekit_url" class="mm-input" value="<?= e($_ENV['LIVEKIT_URL'] ?? ($s['livekit_url'] ?? 'wss://media.meetmind.ai')) ?>"></div>
        <div>
            <label class="mm-label">Default Gemini Summary Model</label>
            <select name="gemini_model" class="mm-select">
                <option value="gemini-3.5-flash-lite" <?= ($s['gemini_model'] ?? 'gemini-3.5-flash-lite') === 'gemini-3.5-flash-lite' ? 'selected' : '' ?>>gemini-3.5-flash-lite</option>
                <option value="gemini-2.5-flash" <?= ($s['gemini_model'] ?? '') === 'gemini-2.5-flash' ? 'selected' : '' ?>>gemini-2.5-flash</option>
                <option value="gemini-2.5-pro" <?= ($s['gemini_model'] ?? '') === 'gemini-2.5-pro' ? 'selected' : '' ?>>gemini-2.5-pro</option>
            </select>
        </div>
        <div><label class="mm-label">Max Recording Retention (Days)</label><input type="number" name="max_retention_days" class="mm-input" value="<?= e($s['max_retention_days'] ?? '90') ?>"></div>
        <div class="form-check form-switch"><input class="form-check-input" name="enforce_strong_auth" type="checkbox" <?= ($s['enforce_strong_auth'] ?? '1') === '1' ? 'checked' : '' ?>><label class="form-check-label">Enforce strong passwords across all tenants</label></div>
        <div><button type="submit" class="btn-mm-primary">Save Global Settings</button></div>
    </form>
</div>
