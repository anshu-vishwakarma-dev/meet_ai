<?php $user = current_user(); ?>
<div class="mb-4">
    <h2 style="font-size:22px;">Settings</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure profile, security, meeting defaults, AI preferences, and appearance</p>
</div>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="mm-card p-2 d-grid gap-1" id="settingsNav">
            <?php
            $tabs = [
                'profile' => ['Profile Settings', 'user'],
                'account' => ['Account & Security', 'shield'],
                'meeting' => ['Meeting Defaults', 'video'],
                'ai' => ['AI Intelligence', 'sparkles'],
                'notifications' => ['Notifications', 'bell'],
                'whatsapp' => ['WhatsApp (Wapzapp)', 'message-circle'],
                'appearance' => ['Appearance', 'palette'],
            ];
            foreach ($tabs as $key => [$lbl, $ico]):
            ?>
                <button type="button" class="mm-nav-item border-0 bg-transparent text-start settings-tab-btn <?= $tab === $key ? 'active' : '' ?>" data-tab="<?= $key ?>">
                    <i data-lucide="<?= $ico ?>" style="width:17px;height:17px;"></i>
                    <span><?= $lbl ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-9">
        <!-- Profile -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'profile' ? '' : 'd-none' ?>" data-pane="profile">
            <h5 class="mb-3">Profile Settings</h5>
            <form method="POST" action="<?= e(url('/settings/profile')) ?>" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-6"><label class="mm-label">Full Name</label><input type="text" name="name" class="mm-input" value="<?= e($user['name']) ?>" required></div>
                <div class="col-md-6"><label class="mm-label">Email Address</label><input type="email" class="mm-input" value="<?= e($user['email']) ?>" readonly></div>
                <div class="col-md-6"><label class="mm-label">Phone Number</label><input type="tel" name="phone" class="mm-input" value="<?= e($user['phone'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="mm-label">Time Zone</label><select name="timezone" class="mm-select"><option value="Asia/Kolkata" <?= $user['timezone']==='Asia/Kolkata'?'selected':'' ?>>Asia/Kolkata (UTC+05:30)</option><option value="America/New_York" <?= $user['timezone']==='America/New_York'?'selected':'' ?>>America/New_York</option><option value="Europe/London" <?= $user['timezone']==='Europe/London'?'selected':'' ?>>Europe/London</option></select></div>
                <div class="col-12"><button type="submit" class="btn-mm-primary">Save Profile</button></div>
            </form>
        </div>

        <!-- Account -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'account' ? '' : 'd-none' ?>" data-pane="account">
            <h5 class="mb-3">Account & Security</h5>
            <form method="POST" action="<?= e(url('/settings/password')) ?>" class="row g-3 mb-4">
                <?= csrf_field() ?>
                <div class="col-md-4"><label class="mm-label">Current Password</label><input type="password" name="current_password" class="mm-input" required></div>
                <div class="col-md-4"><label class="mm-label">New Password</label><input type="password" name="new_password" class="mm-input" minlength="8" required></div>
                <div class="col-md-4"><label class="mm-label">Confirm Password</label><input type="password" name="confirm_password" class="mm-input" minlength="8" required></div>
                <div class="col-12"><button type="submit" class="btn-mm-primary">Update Password</button></div>
            </form>
            <h6 class="mb-2">Active Session</h6>
            <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center" style="border-color:var(--mm-border) !important;">
                <div><strong>Authenticated PHP Session</strong><div style="font-size:12px;color:var(--mm-text-secondary);">User ID #<?= (int) $user['id'] ?> · <?= e($user['role']) ?></div></div>
                <span class="mm-badge mm-badge-success">Active</span>
            </div>
        </div>

        <!-- Meeting -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'meeting' ? '' : 'd-none' ?>" data-pane="meeting">
            <h5 class="mb-3">Meeting Settings</h5>
            <form method="POST" action="<?= e(url('/settings/preferences')) ?>" class="d-grid gap-3" style="max-width:520px;">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="meeting">
                <div><label class="mm-label">Default Microphone</label><select name="default_mic" class="mm-select"><option <?= ($prefs['default_mic']??'')==='Default Built-in Array'?'selected':'' ?>>Default Built-in Array</option><option <?= ($prefs['default_mic']??'')==='AirPods Pro'?'selected':'' ?>>AirPods Pro</option></select></div>
                <div><label class="mm-label">Default Camera</label><select name="default_camera" class="mm-select"><option>Integrated HD Webcam</option></select></div>
                <div><label class="mm-label">Default Meeting Duration</label><select name="default_duration" class="mm-select"><option value="30" <?= ($prefs['default_duration']??45)==30?'selected':'' ?>>30 min</option><option value="45" <?= ($prefs['default_duration']??45)==45?'selected':'' ?>>45 min</option><option value="60" <?= ($prefs['default_duration']??45)==60?'selected':'' ?>>60 min</option></select></div>
                <div class="form-check form-switch"><input class="form-check-input" name="waiting_room_default" type="checkbox" <?= !empty($prefs['waiting_room_default'])?'checked':'' ?>><label class="form-check-label">Enable Waiting Room by default</label></div>
                <div class="form-check form-switch"><input class="form-check-input" name="auto_record_default" type="checkbox" <?= !empty($prefs['auto_record_default'])?'checked':'' ?>><label class="form-check-label">Auto-record meetings I host</label></div>
                <div><button type="submit" class="btn-mm-primary">Save Preferences</button></div>
            </form>
        </div>

        <!-- AI -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'ai' ? '' : 'd-none' ?>" data-pane="ai">
            <h5 class="mb-3">AI Settings</h5>
            <form method="POST" action="<?= e(url('/settings/preferences')) ?>" class="d-grid gap-3" style="max-width:520px;">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="ai">
                <div class="form-check form-switch"><input class="form-check-input" name="ai_notes_enabled" type="checkbox" <?= !empty($prefs['ai_notes_enabled'])?'checked':'' ?>><label class="form-check-label">Enable AI Meeting Notes automatically</label></div>
                <div><label class="mm-label">Default Summary Language</label><select name="summary_language" class="mm-select"><option <?= ($prefs['summary_language']??'')==='English (US)'?'selected':'' ?>>English (US)</option><option <?= ($prefs['summary_language']??'')==='Hindi'?'selected':'' ?>>Hindi</option><option <?= ($prefs['summary_language']??'')==='Spanish'?'selected':'' ?>>Spanish</option></select></div>
                <div><label class="mm-label">Transcript Diarization</label><select name="diarization_mode" class="mm-select"><option>High Precision Speaker Labels</option><option>Standard</option></select></div>
                <div><button type="submit" class="btn-mm-primary">Save AI Settings</button></div>
            </form>
        </div>

        <!-- Notifications -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'notifications' ? '' : 'd-none' ?>" data-pane="notifications">
            <h5 class="mb-3">Notification Settings</h5>
            <form method="POST" action="<?= e(url('/settings/preferences')) ?>" class="d-grid gap-3">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="notifications">
                <div class="form-check form-switch"><input class="form-check-input" name="email_notifications" type="checkbox" <?= !empty($prefs['email_notifications'])?'checked':'' ?>><label class="form-check-label">Email Notifications</label></div>
                <div class="form-check form-switch"><input class="form-check-input" name="inapp_notifications" type="checkbox" <?= !empty($prefs['inapp_notifications'])?'checked':'' ?>><label class="form-check-label">In-App Real-Time Notifications</label></div>
                <div class="form-check form-switch"><input class="form-check-input" name="meeting_reminders" type="checkbox" <?= !empty($prefs['meeting_reminders'])?'checked':'' ?>><label class="form-check-label">Meeting Reminders</label></div>
                <div class="form-check form-switch"><input class="form-check-input" name="task_notifications" type="checkbox" <?= !empty($prefs['task_notifications'])?'checked':'' ?>><label class="form-check-label">Task Notifications</label></div>
                <div><button type="submit" class="btn-mm-primary">Save Preferences</button></div>
            </form>
        </div>

        <!-- WhatsApp (Wapzapp) -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'whatsapp' ? '' : 'd-none' ?>" data-pane="whatsapp">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="mb-1">WhatsApp Notifications (Wapzapp)</h5>
                    <div style="font-size:12.5px;color:var(--mm-text-secondary);">Configure your Wapzapp gateway, username, API key, and default Channel ID</div>
                </div>
                <span class="mm-badge <?= !empty($wapzapp['enabled']) ? 'mm-badge-success' : 'mm-badge-neutral' ?>"><?= !empty($wapzapp['enabled']) ? 'Enabled' : 'Disabled' ?></span>
            </div>

            <form method="POST" action="<?= e(url('/settings/wapzapp')) ?>" class="row g-3 mb-4">
                <?= csrf_field() ?>
                <div class="col-md-6">
                    <label class="mm-label">Wapzapp Base URL</label>
                    <input type="url" name="wapzapp_base_url" class="mm-input" value="<?= e($wapzapp['base_url'] ?? 'https://wapzapp.itways.in/api') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="mm-label">Wapzapp Username *</label>
                    <input type="text" name="wapzapp_username" class="mm-input" value="<?= e($wapzapp['username'] ?? '') ?>" placeholder="Your connected Wapzapp username" required>
                </div>
                <div class="col-md-6">
                    <label class="mm-label">Wapzapp Session ID / Token *</label>
                    <input type="text" name="wapzapp_session_token" class="mm-input" value="<?= e($wapzapp['session_token'] ?? '') ?>" placeholder="84c040ae-..." required>
                </div>
                <div class="col-md-6">
                    <label class="mm-label">Wapzapp API Key</label>
                    <input type="text" name="wapzapp_api_key" class="mm-input" value="<?= e($wapzapp['api_key'] ?? '') ?>" placeholder="wapzapp_...">
                </div>
                <div class="col-md-12">
                    <label class="mm-label">Default Channel ID (Optional)</label>
                    <input type="text" name="wapzapp_channel_id" class="mm-input" value="<?= e($wapzapp['channel_id'] ?? '') ?>" placeholder="e.g., 120363...">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="wapzapp_enabled" id="wapzappEnabled" <?= !empty($wapzapp['enabled']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="wapzappEnabled">Enable automatic WhatsApp invites when scheduling meetings</label>
                    </div>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-mm-primary">Save Wapzapp Settings</button>
                </div>
            </form>

            <hr style="border-color:var(--mm-border);">
            <div class="alert alert-info py-2 px-3 mb-3" style="font-size:12.5px;">
                <strong>Important:</strong> Make sure <strong>Wapzapp Username</strong> matches your account on <code>https://wapzapp.itways.in</code> where your WhatsApp QR session is <strong>Connected</strong> and this API key was generated (otherwise Wapzapp returns <code>403 Session not found or access denied</code>).
            </div>
            <h6 class="mb-2">Send Test WhatsApp Message</h6>
            <div class="row g-2 align-items-end mb-4">
                <div class="col-md-5">
                    <label class="mm-label">Phone Number</label>
                    <input type="text" id="waTestPhone" class="mm-input" value="<?= e($user['phone'] ?? '') ?>" placeholder="e.g., 8090910253">
                </div>
                <div class="col-md-4">
                    <label class="mm-label">Or Channel ID</label>
                    <input type="text" id="waTestChannel" class="mm-input" placeholder="Optional Channel ID">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn-mm-secondary w-100" onclick="testWapzappSend()">Send Test</button>
                </div>
            </div>

            <h6 class="mb-2">Recent WhatsApp Delivery Logs</h6>
            <div class="mm-table-wrap">
                <table class="mm-table">
                    <thead><tr><th>Time</th><th>Type</th><th>Recipient</th><th>HTTP</th><th>Status</th><th>Response</th></tr></thead>
                    <tbody>
                        <?php foreach ($whatsappLogs ?? [] as $wl): ?>
                            <tr>
                                <td style="font-size:12px;color:var(--mm-text-secondary);"><?= e($wl['created_at']) ?></td>
                                <td><span class="mm-badge mm-badge-neutral"><?= e($wl['send_type']) ?></span></td>
                                <td class="fw-semibold"><?= e($wl['recipient']) ?></td>
                                <td><?= (int) $wl['http_status'] ?></td>
                                <td><span class="mm-badge <?= $wl['status'] === 'Sent' ? 'mm-badge-success' : 'mm-badge-danger' ?>"><?= e($wl['status']) ?></span></td>
                                <td style="font-size:11.5px;max-width:240px;" class="text-truncate"><?= e($wl['response_body']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($whatsappLogs)): ?>
                            <tr><td colspan="6" class="text-center py-3" style="color:var(--mm-text-secondary);">No WhatsApp messages sent yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Appearance -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'appearance' ? '' : 'd-none' ?>" data-pane="appearance">
            <h5 class="mb-2">Appearance</h5>
            <p style="font-size:13px;color:var(--mm-text-secondary);" class="mb-3">Theme saves both locally and in MySQL preferences.</p>
            <form method="POST" action="<?= e(url('/settings/preferences')) ?>" class="d-flex flex-wrap gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="appearance">
                <button type="submit" name="theme_mode" value="light" class="btn-mm-secondary" onclick="MeetMind.applyTheme('light')"><i data-lucide="sun" style="width:15px;height:15px;"></i> Light Theme</button>
                <button type="submit" name="theme_mode" value="dark" class="btn-mm-secondary" onclick="MeetMind.applyTheme('dark')"><i data-lucide="moon" style="width:15px;height:15px;"></i> Dark Theme</button>
                <button type="submit" name="theme_mode" value="system" class="btn-mm-secondary" onclick="MeetMind.applyTheme('system')"><i data-lucide="monitor" style="width:15px;height:15px;"></i> System Theme</button>
            </form>
        </div>
    </div>
</div>

<script>
async function testWapzappSend() {
    try {
        const res = await MeetMind.api('<?= e(url('/settings/wapzapp-test')) ?>', {
            phone: document.getElementById('waTestPhone').value,
            channel_id: document.getElementById('waTestChannel').value,
        });
        MeetMind.toast(res.message, 'success');
        setTimeout(() => location.reload(), 900);
    } catch (e) {
        MeetMind.toast(e.message, 'danger');
        setTimeout(() => location.reload(), 1200);
    }
}
document.querySelectorAll('.settings-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.settings-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const target = btn.dataset.tab;
        document.querySelectorAll('.settings-pane').forEach(p => p.classList.toggle('d-none', p.dataset.pane !== target));
    });
});
</script>
