<?php
$user = current_user();
$guestName = $user['name'] ?? 'Guest';
$guestInitials = $user ? $user['avatar_initials'] : 'GU';
$targetJoinUrl = $joinUrl ?? url('/meeting-room/live?id=' . $meeting['id']);
$targetCancelUrl = $cancelUrl ?? url($user ? '/meetings' : '/');
$pageScripts = ['js/meeting-room.js'];
?>
<div class="min-vh-100 d-flex flex-column justify-content-center align-items-center p-3 p-md-4" style="background:#0B0F1A;">
    <div class="w-100 mb-4 d-flex align-items-center justify-content-between" style="max-width:980px;">
        <a href="<?= e($targetCancelUrl) ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none">
            <span class="mm-brand-mark"><i data-lucide="brain-circuit" style="width:18px;height:18px;"></i></span>
            <span style="font-family:Manrope,sans-serif;font-weight:800;font-size:18px;">MeetMind AI</span>
        </a>
        <span class="mm-badge mm-badge-ai"><i data-lucide="shield-check" style="width:13px;height:13px;"></i> End-to-End Encrypted Room</span>
    </div>

    <div class="mm-dark-card p-4 p-lg-5 w-100" style="max-width:980px;">
        <?php if ($isInstant): ?>
            <div class="alert alert-primary d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" style="background:rgba(81,70,229,0.18);border-color:rgba(81,70,229,0.4);color:#E0E7FF;">
                <div>
                    <strong>Instant Meeting Created (<?= e($meeting['id']) ?>)</strong> — Share this link with teammates before joining.
                </div>
                <button type="button" class="btn btn-sm btn-light fw-semibold" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Invitation link copied!')">
                    Copy Invite Link
                </button>
            </div>
        <?php endif; ?>

        <div id="prejoinDeviceAlert" class="alert alert-warning d-none mb-4" style="background:rgba(245,158,11,0.14);border-color:rgba(245,158,11,0.4);color:#FDE68A;">
            <strong>Camera/Microphone notice:</strong> <span id="prejoinDeviceAlertText">Could not access hardware camera. You can still join with avatar & simulated preview.</span>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="position-relative rounded-4 overflow-hidden d-flex align-items-center justify-content-center" style="background:#0F172A;height:340px;border:1px solid rgba(148,163,184,0.2);">
                    <video id="prejoinVideo" autoplay muted playsinline class="w-100 h-100 d-none" style="object-fit:cover;transform:scaleX(-1);"></video>
                    <div id="prejoinAvatarFallback" class="text-center">
                        <div class="mm-tile-avatar mx-auto mb-3" style="background:#5146E5;"><?= e($guestInitials) ?></div>
                        <div class="text-secondary" style="font-size:13px;">Camera preview is off or awaiting permission</div>
                    </div>

                    <div class="position-absolute bottom-0 start-0 end-0 p-3 d-flex justify-content-center gap-2" style="background:linear-gradient(transparent,rgba(0,0,0,0.65));">
                        <button type="button" id="prejoinMicBtn" class="mm-ctrl-btn" title="Toggle Microphone">
                            <i data-lucide="mic" style="width:18px;height:18px;"></i>
                        </button>
                        <button type="button" id="prejoinCamBtn" class="mm-ctrl-btn" title="Toggle Camera">
                            <i data-lucide="video" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <span class="mm-badge mm-badge-primary mb-2"><?= e($meeting['id']) ?></span>
                <h2 class="text-white mb-1" style="font-size:21px;"><?= e($meeting['title']) ?></h2>
                <p class="mb-4" style="color:#94A3B8;font-size:13px;">Host: <?= e($meeting['host']) ?> · AI Meeting Notes enabled</p>

                <div class="d-grid gap-3">
                    <div>
                        <label class="form-label text-light" style="font-size:12.5px;">Display Name</label>
                        <input id="prejoinDisplayName" type="text" class="mm-dark-input" value="<?= e($user['name'] ?? '') ?>" placeholder="Enter your display name">
                    </div>
                    <div>
                        <label class="form-label text-light" style="font-size:12.5px;">Microphone</label>
                        <select id="prejoinMicSelect" class="mm-dark-input">
                            <option value="">System Default Microphone</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-light" style="font-size:12.5px;">Speaker</label>
                        <select id="prejoinSpeakerSelect" class="mm-dark-input">
                            <option value="">System Default Speakers</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <a id="prejoinJoinBtn" href="<?= e($targetJoinUrl) ?>" onclick="const n=document.getElementById('prejoinDisplayName').value.trim(); if(n){ this.href='<?= e($targetJoinUrl) ?>' + (this.href.includes('?') ? '&' : '?') + 'name=' + encodeURIComponent(n); }" class="btn-mm-primary flex-grow-1 py-2">
                            <i data-lucide="log-in" style="width:16px;height:16px;"></i> Join Meeting
                        </a>
                        <button type="button" class="btn-mm-secondary" style="background:#1E293B;border-color:#334155;color:#F8FAFC;" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Invite link copied!')">
                            <i data-lucide="copy" style="width:16px;height:16px;"></i>
                        </button>
                    </div>
                    <a href="<?= e($targetCancelUrl) ?>" class="text-center text-secondary mt-1" style="font-size:12.5px;">Cancel &amp; return</a>
                </div>
            </div>
        </div>
    </div>
</div>
