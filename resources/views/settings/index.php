<?php $user = current_user(); ?>
<div class="mb-4">
    <h2 style="font-size:22px;">Settings</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure profile, security, meeting defaults, AI preferences, and appearance</p>
</div>

<div class="row g-4">
    <!-- Left Settings Navigation -->
    <div class="col-lg-3">
        <div class="mm-card p-2 d-grid gap-1" id="settingsNav">
            <?php
            $tabs = [
                'profile' => ['Profile Settings', 'user'],
                'account' => ['Account & Security', 'shield'],
                'meeting' => ['Meeting Defaults', 'video'],
                'ai' => ['AI Intelligence', 'sparkles'],
                'notifications' => ['Notifications', 'bell'],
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

    <!-- Settings Content -->
    <div class="col-lg-9">
        <!-- Profile -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'profile' ? '' : 'd-none' ?>" data-pane="profile">
            <h5 class="mb-3">Profile Settings</h5>
            <form onsubmit="event.preventDefault(); MeetMind.toast('Profile saved!','success')" class="row g-3">
                <div class="col-md-6"><label class="mm-label">Full Name</label><input type="text" class="mm-input" value="<?= e($user['name']) ?>"></div>
                <div class="col-md-6"><label class="mm-label">Email Address</label><input type="email" class="mm-input" value="<?= e($user['email']) ?>"></div>
                <div class="col-md-6"><label class="mm-label">Phone Number</label><input type="tel" class="mm-input" value="+91 98201 44510"></div>
                <div class="col-md-6"><label class="mm-label">Time Zone</label><select class="mm-select"><option selected>Asia/Kolkata (UTC+05:30)</option><option>America/New_York</option><option>Europe/London</option></select></div>
                <div class="col-12"><button type="submit" class="btn-mm-primary">Save Profile</button></div>
            </form>
        </div>

        <!-- Account -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'account' ? '' : 'd-none' ?>" data-pane="account">
            <h5 class="mb-3">Account & Security</h5>
            <form onsubmit="event.preventDefault(); MeetMind.toast('Password updated!','success')" class="row g-3 mb-4">
                <div class="col-md-4"><label class="mm-label">Current Password</label><input type="password" class="mm-input" required></div>
                <div class="col-md-4"><label class="mm-label">New Password</label><input type="password" class="mm-input" required></div>
                <div class="col-md-4"><label class="mm-label">Confirm Password</label><input type="password" class="mm-input" required></div>
                <div class="col-12"><button type="submit" class="btn-mm-primary">Update Password</button></div>
            </form>
            <h6 class="mb-2">Active Sessions</h6>
            <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center" style="border-color:var(--mm-border) !important;">
                <div><strong>Windows 11 · Chrome 131</strong><div style="font-size:12px;color:var(--mm-text-secondary);">Bengaluru, IN · Current session</div></div>
                <span class="mm-badge mm-badge-success">Active</span>
            </div>
        </div>

        <!-- Meeting -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'meeting' ? '' : 'd-none' ?>" data-pane="meeting">
            <h5 class="mb-3">Meeting Settings</h5>
            <div class="d-grid gap-3" style="max-width:520px;">
                <div><label class="mm-label">Default Microphone</label><select class="mm-select"><option>Default Built-in Array</option><option>AirPods Pro</option></select></div>
                <div><label class="mm-label">Default Camera</label><select class="mm-select"><option>Integrated HD Webcam</option></select></div>
                <div><label class="mm-label">Default Meeting Duration</label><select class="mm-select"><option>30 min</option><option selected>45 min</option><option>60 min</option></select></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Enable Waiting Room by default</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Auto-record meetings I host</label></div>
                <div><button type="button" class="btn-mm-primary" onclick="MeetMind.toast('Meeting defaults saved!','success')">Save Preferences</button></div>
            </div>
        </div>

        <!-- AI -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'ai' ? '' : 'd-none' ?>" data-pane="ai">
            <h5 class="mb-3">AI Settings</h5>
            <div class="d-grid gap-3" style="max-width:520px;">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Enable AI Meeting Notes automatically</label></div>
                <div><label class="mm-label">Default Summary Language</label><select class="mm-select"><option selected>English (US)</option><option>English (UK)</option><option>Hindi</option><option>Spanish</option></select></div>
                <div><label class="mm-label">Transcript Diarization</label><select class="mm-select"><option selected>High Precision Speaker Labels</option><option>Standard</option></select></div>
                <div><button type="button" class="btn-mm-primary" onclick="MeetMind.toast('AI settings updated!','success')">Save AI Settings</button></div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'notifications' ? '' : 'd-none' ?>" data-pane="notifications">
            <h5 class="mb-3">Notification Settings</h5>
            <div class="d-grid gap-3">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Email Notifications (AI Summaries & Invites)</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">In-App Real-Time Notifications</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Meeting Reminders (10 minutes before start)</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Task Assignment & Deadline Reminders</label></div>
                <div><button type="button" class="btn-mm-primary" onclick="MeetMind.toast('Notification preferences saved!','success')">Save Preferences</button></div>
            </div>
        </div>

        <!-- Appearance -->
        <div class="mm-card p-4 settings-pane <?= $tab === 'appearance' ? '' : 'd-none' ?>" data-pane="appearance">
            <h5 class="mb-2">Appearance</h5>
            <p style="font-size:13px;color:var(--mm-text-secondary);" class="mb-3">Choose how the MeetMind AI workspace appears. Live Meeting Rooms always use a dark theme.</p>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn-mm-secondary" data-theme-choice="light" onclick="MeetMind.applyTheme('light'); MeetMind.toast('Applied Light Theme','success')"><i data-lucide="sun" style="width:15px;height:15px;"></i> Light Theme</button>
                <button type="button" class="btn-mm-secondary" data-theme-choice="dark" onclick="MeetMind.applyTheme('dark'); MeetMind.toast('Applied Dark Theme','success')"><i data-lucide="moon" style="width:15px;height:15px;"></i> Dark Theme</button>
                <button type="button" class="btn-mm-secondary" data-theme-choice="system" onclick="MeetMind.applyTheme('system'); MeetMind.toast('Synced with System Theme','success')"><i data-lucide="monitor" style="width:15px;height:15px;"></i> System Theme</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.settings-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.settings-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const target = btn.dataset.tab;
        document.querySelectorAll('.settings-pane').forEach(p => p.classList.toggle('d-none', p.dataset.pane !== target));
    });
});
</script>
