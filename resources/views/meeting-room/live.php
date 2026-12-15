<?php
$user = current_user();
$pageScripts = ['js/meeting-room.js', 'js/chat.js'];
?>
<div class="mm-room-shell" id="mmLiveRoom" data-meeting-id="<?= e($meeting['id']) ?>" data-user-name="<?= e($user['name']) ?>">
    <!-- Meeting Header -->
    <header class="mm-room-header">
        <div class="d-flex align-items-center gap-3 min-width-0">
            <div class="d-flex align-items-center gap-2">
                <span class="mm-brand-mark" style="width:30px;height:30px;"><i data-lucide="brain-circuit" style="width:16px;height:16px;"></i></span>
                <span class="d-none d-md-inline fw-bold text-white" style="font-size:14px;">MeetMind AI</span>
            </div>
            <div class="vr bg-secondary opacity-25 d-none d-md-block" style="height:22px;"></div>
            <div class="min-width-0">
                <div class="fw-semibold text-white text-truncate" style="font-size:14px;"><?= e($meeting['title']) ?></div>
                <div class="d-flex align-items-center gap-2" style="font-size:11.5px;color:#94A3B8;">
                    <span id="mmMeetingTimer">00:14:22</span>
                    <span>·</span>
                    <span class="text-success d-inline-flex align-items-center gap-1"><i data-lucide="wifi" style="width:12px;height:12px;"></i> HD Connected</span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span id="mmRecordingBadge" class="mm-badge mm-badge-danger" style="cursor:pointer;" title="Recording Active">
                <span class="rounded-circle bg-danger d-inline-block" style="width:7px;height:7px;"></span> REC
            </span>
            <span class="mm-badge mm-badge-ai d-none d-sm-inline-flex"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> AI Notes On</span>
            <span class="mm-badge d-none d-md-inline-flex" style="background:rgba(22,163,74,0.16);color:#4ADE80;" title="Encrypted LiveKit Room">
                <i data-lucide="shield-check" style="width:12px;height:12px;"></i> Encrypted
            </span>
            <button type="button" class="btn btn-sm btn-outline-light border-secondary" onclick="RoomUI.togglePanel('details')" title="Meeting Details">
                <i data-lucide="info" style="width:14px;height:14px;"></i>
            </button>
        </div>
    </header>

    <!-- Main Stage -->
    <div class="mm-room-stage">
        <div class="mm-video-area" id="mmVideoArea">
            <!-- Screen share banner (hidden by default) -->
            <div id="mmScreenShareBanner" class="d-none px-3 py-2 rounded-3 d-flex align-items-center justify-content-between" style="background:rgba(81,70,229,0.24);border:1px solid rgba(81,70,229,0.5);">
                <div class="d-flex align-items-center gap-2 text-white" style="font-size:13px;">
                    <i data-lucide="monitor-up" style="width:16px;height:16px;color:#A5B4FC;"></i>
                    <span>You are sharing your screen</span>
                </div>
                <button type="button" class="btn btn-sm btn-danger" onclick="RoomUI.toggleScreenShare()">Stop Sharing</button>
            </div>

            <!-- Grid Layout Selector & Pagination Info -->
            <div class="d-flex align-items-center justify-content-between px-1" style="font-size:12px;color:#94A3B8;">
                <div id="mmGridSummary">4 Participants · Responsive 2×2 Grid</div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-dark border-secondary py-0 px-2" onclick="RoomUI.cycleSimulatedCount()">Test Grid Size (1 / 2 / 4 / 6)</button>
                    <div id="mmGridPagination" class="d-none align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-dark border-secondary py-0 px-2" onclick="RoomUI.prevPage()">Prev</button>
                        <span id="mmPageLabel">1/2</span>
                        <button type="button" class="btn btn-sm btn-dark border-secondary py-0 px-2" onclick="RoomUI.nextPage()">Next</button>
                    </div>
                </div>
            </div>

            <div id="mmVideoGrid" class="mm-video-grid grid-4"></div>
        </div>

        <!-- Collapsible Side Panel: Participants -->
        <aside id="panel-participants" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="users" style="width:16px;height:16px;"></i> Participants (<span id="mmParticipantCountLabel">4</span>)
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="p-2 border-bottom" style="border-color:rgba(148,163,184,0.14) !important;">
                <div class="d-flex gap-2">
                    <input type="search" id="mmParticipantSearch" class="mm-dark-input py-1" placeholder="Search participants...">
                    <button type="button" class="btn-mm-primary btn-sm" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Invite link copied!')">Invite</button>
                </div>
            </div>
            <div class="mm-room-panel-body d-grid gap-2 align-content-start" id="mmParticipantsList"></div>
        </aside>

        <!-- Collapsible Side Panel: Chat -->
        <aside id="panel-chat" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="message-square" style="width:16px;height:16px;"></i> Meeting Chat
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-flex flex-column gap-3" id="mmChatMessages">
                <div class="d-flex gap-2">
                    <span class="mm-avatar mm-avatar-sm" style="background:#8B5CF6;">ER</span>
                    <div>
                        <div style="font-size:12px;"><strong class="text-white">Elena Rostova</strong> <span class="text-secondary">18:32</span></div>
                        <div class="p-2 rounded-3 mt-1" style="background:#1E293B;font-size:13px;">Shared the latest Figma prototype links for the v2.5 AI notes view.</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="mm-avatar mm-avatar-sm" style="background:#0EA5E9;">MV</span>
                    <div>
                        <div style="font-size:12px;"><strong class="text-white">Marcus Vance</strong> <span class="text-secondary">18:35</span></div>
                        <div class="p-2 rounded-3 mt-1" style="background:#1E293B;font-size:13px;">Looks super clean! LiveKit token rotation patch is ready for staging.</div>
                    </div>
                </div>
            </div>
            <form id="mmChatForm" class="p-3 border-top" style="border-color:rgba(148,163,184,0.14) !important;">
                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="ChatUI.appendEmoji('👍')">👍</button>
                    <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="ChatUI.appendEmoji('🚀')">🚀</button>
                    <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="ChatUI.appendEmoji('👏')">👏</button>
                    <label class="btn btn-sm btn-dark border-secondary ms-auto mb-0" title="Attach File">
                        <i data-lucide="paperclip" style="width:14px;height:14px;"></i>
                        <input type="file" id="mmChatFileInput" class="d-none">
                    </label>
                </div>
                <div class="d-flex gap-2">
                    <input type="text" id="mmChatInput" class="mm-dark-input" placeholder="Send a message to everyone...">
                    <button type="submit" class="btn-mm-primary px-3"><i data-lucide="send" style="width:15px;height:15px;"></i></button>
                </div>
            </form>
        </aside>

        <!-- Collapsible Side Panel: AI Assistant -->
        <aside id="panel-ai" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="sparkles" style="width:16px;height:16px;color:#A78BFA;"></i> AI Meeting Assistant
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-grid gap-3 align-content-start">
                <div class="p-3 rounded-3" style="background:rgba(139,92,246,0.14);border:1px solid rgba(139,92,246,0.3);">
                    <div class="fw-semibold mb-1" style="font-size:12.5px;color:#DDD6FE;">Live Key Points</div>
                    <ul class="mb-0 ps-3" style="font-size:12.5px;color:#E2E8F0;">
                        <li>SOC2 compliance hub targeted for Dec 22 release.</li>
                        <li>680ms streaming diarization approved for canary.</li>
                    </ul>
                </div>

                <div>
                    <div class="fw-semibold mb-2 text-white" style="font-size:12.5px;">Potential Action Items</div>
                    <div class="p-2 rounded-3 mb-2" style="background:#1E293B;font-size:12.5px;">
                        <div class="fw-semibold text-white">Expose Compliance Hub in Settings</div>
                        <div class="text-secondary">Suggested owner: Marcus Vance</div>
                    </div>
                </div>

                <div>
                    <div class="fw-semibold mb-2 text-white" style="font-size:12.5px;">Live Transcript</div>
                    <div class="d-grid gap-2" style="font-size:12px;">
                        <?php foreach (array_slice($transcript, 0, 4) as $tr): ?>
                            <div class="p-2 rounded-2" style="background:#0F172A;">
                                <span class="fw-semibold" style="color:<?= e($tr['color']) ?>;"><?= e($tr['speaker']) ?></span>
                                <span class="text-secondary ms-1"><?= e($tr['time']) ?></span>
                                <div class="text-light mt-1"><?= e($tr['text']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <form class="p-3 border-top" style="border-color:rgba(148,163,184,0.14) !important;" onsubmit="event.preventDefault(); const q=this.querySelector('input').value.trim(); if(!q)return; MeetMind.toast('AI Assistant answered: \"3 action items have been identified so far.\"','primary'); this.reset();">
                <div class="d-flex gap-2">
                    <input type="text" class="mm-dark-input" placeholder="Ask AI about this meeting...">
                    <button type="submit" class="btn-mm-ai px-3"><i data-lucide="sparkles" style="width:14px;height:14px;"></i></button>
                </div>
            </form>
        </aside>

        <!-- Collapsible Side Panel: Meeting Details -->
        <aside id="panel-details" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white">Meeting Details</div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-grid gap-3 align-content-start" style="font-size:13px;">
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Meeting Title</div>
                    <div class="fw-semibold text-white"><?= e($meeting['title']) ?></div>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Meeting ID</div>
                    <div class="fw-semibold text-white"><?= e($meeting['id']) ?></div>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Invitation Link</div>
                    <div class="p-2 rounded-2 mt-1 text-break" style="background:#1E293B;font-size:12px;"><?= e($meeting['invite_link']) ?></div>
                    <button type="button" class="btn-mm-primary btn-sm w-100 mt-2" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Meeting link copied!')">Copy Meeting Link</button>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Passcode</div>
                    <div class="fw-semibold text-white"><?= e($meeting['password'] ?: 'None required') ?></div>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Host & Permissions</div>
                    <div class="text-white"><?= e($meeting['host']) ?> (Host) · Screen share & chat enabled</div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Bottom Meeting Controls Toolbar -->
    <footer class="mm-room-controls">
        <div class="d-none d-lg-flex align-items-center gap-2 text-secondary" style="font-size:12.5px;">
            <span class="fw-semibold text-white"><?= e($meeting['id']) ?></span>
            <span>·</span>
            <span>LiveKit Mesh Ready</span>
        </div>

        <div class="mm-ctrl-group mx-auto">
            <button type="button" id="ctrlMicBtn" class="mm-ctrl-btn" title="Mute / Unmute Mic" onclick="RoomUI.toggleMic()">
                <i data-lucide="mic" style="width:19px;height:19px;"></i>
            </button>
            <button type="button" id="ctrlCamBtn" class="mm-ctrl-btn" title="Start / Stop Camera" onclick="RoomUI.toggleCam()">
                <i data-lucide="video" style="width:19px;height:19px;"></i>
            </button>
            <button type="button" id="ctrlShareBtn" class="mm-ctrl-btn" title="Share Screen" onclick="RoomUI.toggleScreenShare()">
                <i data-lucide="monitor-up" style="width:19px;height:19px;"></i>
            </button>
            <button type="button" id="ctrlHandBtn" class="mm-ctrl-btn" title="Raise Hand" onclick="RoomUI.toggleHand()">
                <i data-lucide="hand" style="width:19px;height:19px;"></i>
            </button>

            <div class="dropup">
                <button type="button" class="mm-ctrl-btn" data-bs-toggle="dropdown" title="Send Reaction">
                    <i data-lucide="smile" style="width:19px;height:19px;"></i>
                </button>
                <div class="dropdown-menu p-2 bg-dark border-secondary">
                    <div class="d-flex gap-1">
                        <?php foreach (['👍','👏','❤️','🎉','🔥','💡'] as $emoji): ?>
                            <button type="button" class="btn btn-sm btn-dark fs-5" onclick="RoomUI.sendReaction('<?= $emoji ?>')"><?= $emoji ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <button type="button" class="mm-ctrl-btn" title="Participants" onclick="RoomUI.togglePanel('participants')">
                <i data-lucide="users" style="width:19px;height:19px;"></i>
            </button>
            <button type="button" class="mm-ctrl-btn" title="Meeting Chat" onclick="RoomUI.togglePanel('chat')">
                <i data-lucide="message-square" style="width:19px;height:19px;"></i>
                <span id="mmChatUnreadDot" class="position-absolute top-0 end-0 translate-middle p-1 bg-primary border border-dark rounded-circle"></span>
            </button>
            <button type="button" class="mm-ctrl-btn active-ai" title="AI Assistant" onclick="RoomUI.togglePanel('ai')">
                <i data-lucide="sparkles" style="width:19px;height:19px;"></i>
            </button>

            <div class="dropup">
                <button type="button" class="mm-ctrl-btn" data-bs-toggle="dropdown" title="More Options">
                    <i data-lucide="more-vertical" style="width:19px;height:19px;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                    <li><button class="dropdown-item text-light" type="button" onclick="RoomUI.toggleRecording()"><i data-lucide="disc" style="width:14px;height:14px;"></i> Toggle Recording</button></li>
                    <li><button class="dropdown-item text-light" type="button" onclick="RoomUI.togglePanel('details')"><i data-lucide="info" style="width:14px;height:14px;"></i> Meeting Details</button></li>
                    <li><button class="dropdown-item text-light" type="button" onclick="MeetMind.toast('Live captions enabled','success')"><i data-lucide="captions" style="width:14px;height:14px;"></i> Turn on Captions</button></li>
                </ul>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="<?= e(url('/meeting-room/ended?id=' . $meeting['id'])) ?>" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">Leave</a>
            <button type="button" class="mm-ctrl-btn danger-pill" onclick="MeetMind.confirmAction({title:'End meeting for everyone?',text:'Recording and AI Summary processing will begin immediately.',confirmText:'End Meeting'}, ()=>location.href='<?= e(url('/meeting-room/ended?id=' . $meeting['id'])) ?>')">
                <i data-lucide="phone-off" style="width:16px;height:16px;"></i>
                <span class="d-none d-sm-inline">End</span>
            </button>
        </div>
    </footer>
</div>
