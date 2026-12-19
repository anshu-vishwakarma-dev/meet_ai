<?php
$user = current_user();
$activeUserName = $displayName ?? ($user['name'] ?? 'Guest');
$activeColor = $user['avatar_color'] ?? '#5146E5';
$isGuest = !empty($guestMode) || ($user === null);
$chatUrl = $chatEndpoint ?? url('/meeting-room/chat');
$chatUploadUrl = $chatUploadEndpoint ?? url('/meeting-room/upload-chat-file');
$attachBase = $attachBaseUrl ?? url('/meeting-room/attachment?id=');
$pollsUrl = $pollsEndpoint ?? url('/meeting-room/polls');
$pollVoteUrl = $pollVoteEndpoint ?? url('/meeting-room/polls/vote');
$exitUrl = $leaveUrl ?? url($isGuest ? '/room/ended?id=' . $meeting['id'] : '/dashboard');
$pageScripts = ['js/meeting-room.js?v=3', 'js/chat.js?v=2'];

$roomParticipants = [
    [
        'id' => 'local',
        'name' => $activeUserName . ' (You)',
        'role' => (!$isGuest && $meeting['host'] === $activeUserName) ? 'Host' : 'Participant',
        'color' => $activeColor,
        'mic' => true,
        'cam' => true,
        'speaking' => true,
        'hand' => false,
        'quality' => 'HD',
    ],
];
?>
<div class="mm-room-shell"
     id="mmLiveRoom"
     data-meeting-db-id="<?= (int) $meeting['db_id'] ?>"
     data-meeting-id="<?= e($meeting['id']) ?>"
     data-user-name="<?= e($activeUserName) ?>"
     data-chat-endpoint="<?= e($chatUrl) ?>"
     data-chat-upload-endpoint="<?= e($chatUploadUrl) ?>"
     data-attach-base-url="<?= e($attachBase) ?>"
     data-polls-endpoint="<?= e($pollsUrl) ?>"
     data-poll-vote-endpoint="<?= e($pollVoteUrl) ?>"
     data-is-guest="<?= $isGuest ? '1' : '0' ?>"
     data-livekit-url="<?= e($livekitUrl) ?>"
     data-livekit-token="<?= e($livekitToken) ?>"
     data-participants='<?= e(json_encode($roomParticipants)) ?>'>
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
                    <span id="mmMeetingTimer">00:00:00</span>
                    <span>·</span>
                    <span id="mmLiveKitStatusBadge" class="text-warning d-inline-flex align-items-center gap-1"><i data-lucide="wifi" style="width:12px;height:12px;"></i> Connecting to LiveKit...</span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span id="mmRecordingBadge" class="mm-badge mm-badge-danger d-none" style="cursor:pointer;" onclick="RoomUI.toggleRecording()" title="Recording Active — Click to stop">
                <span class="rounded-circle bg-danger d-inline-block" style="width:7px;height:7px;"></span> REC
            </span>
            <span class="mm-badge mm-badge-ai d-none d-sm-inline-flex"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> AI Notes On</span>
            <button type="button" class="btn btn-sm btn-outline-light border-secondary" onclick="RoomUI.togglePanel('details')" title="Meeting Details">
                <i data-lucide="info" style="width:14px;height:14px;"></i>
            </button>
        </div>
    </header>

    <!-- Main Stage -->
    <div class="mm-room-stage">
        <div class="mm-video-area" id="mmVideoArea">
            <div id="mmScreenShareBanner" class="d-none px-3 py-2 rounded-3 d-flex align-items-center justify-content-between" style="background:rgba(81,70,229,0.24);border:1px solid rgba(81,70,229,0.5);">
                <div class="d-flex align-items-center gap-2 text-white" style="font-size:13px;">
                    <i data-lucide="monitor-up" style="width:16px;height:16px;color:#A5B4FC;"></i>
                    <span>You are sharing your screen</span>
                </div>
                <button type="button" class="btn btn-sm btn-danger" onclick="RoomUI.toggleScreenShare()">Stop Sharing</button>
            </div>

            <div class="d-flex align-items-center justify-content-between px-1" style="font-size:12px;color:#94A3B8;">
                <div id="mmGridSummary"><?= count($roomParticipants) ?> Participant(s) · Adaptive Grid</div>
                <div id="mmGridPagination" class="d-none align-items-center gap-1">
                    <button type="button" class="btn btn-sm btn-dark border-secondary py-0 px-2" onclick="RoomUI.prevPage()">Prev</button>
                    <span id="mmPageLabel">1/1</span>
                    <button type="button" class="btn btn-sm btn-dark border-secondary py-0 px-2" onclick="RoomUI.nextPage()">Next</button>
                </div>
            </div>

            <div id="mmVideoGrid" class="mm-video-grid grid-4"></div>
        </div>

        <!-- Participants Panel -->
        <aside id="panel-participants" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="users" style="width:16px;height:16px;"></i> Participants (<span id="mmParticipantCountLabel"><?= count($roomParticipants) ?></span>)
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

        <!-- Chat Panel (MySQL persisted) -->
        <aside id="panel-chat" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="message-square" style="width:16px;height:16px;"></i> Meeting Chat
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-flex flex-column gap-3" id="mmChatMessages">
                <?php foreach ($chatMessages as $cm): ?>
                    <div class="d-flex gap-2">
                        <span class="mm-avatar mm-avatar-sm" style="background:<?= e($cm['sender_color']) ?>;"><?= e($cm['sender_initials']) ?></span>
                        <div>
                            <div style="font-size:12px;"><strong class="text-white"><?= e($cm['sender_name']) ?></strong> <span class="text-secondary"><?= e(date('H:i', strtotime($cm['created_at']))) ?></span></div>
                            <div class="p-2 rounded-3 mt-1" style="background:#1E293B;font-size:13px;">
                                <?= e($cm['message_text']) ?>
                                <?php if (!empty($cm['attachment_name'])): ?>
                                    <?php if (!empty($cm['attachment_id'])): ?>
                                        <div class="mt-1"><a href="<?= e($attachBase . (int) $cm['attachment_id']) ?>" target="_blank" class="text-info text-decoration-underline">📎 <?= e($cm['attachment_name']) ?></a></div>
                                    <?php else: ?>
                                        <div class="mt-1 text-info">📎 <?= e($cm['attachment_name']) ?></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($chatMessages)): ?>
                    <div id="mmChatEmptyHint" class="text-center text-secondary py-4" style="font-size:12.5px;">No messages yet. Say hello to everyone!</div>
                <?php endif; ?>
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

        <!-- AI Assistant Panel -->
        <aside id="panel-ai" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="sparkles" style="width:16px;height:16px;color:#A78BFA;"></i> AI Meeting Assistant
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-grid gap-3 align-content-start">
                <div id="mmRoomAiAnswer" class="p-3 rounded-3" style="background:rgba(139,92,246,0.14);border:1px solid rgba(139,92,246,0.3);font-size:12.5px;color:#E2E8F0;">
                    Ask any question below to query your organization's meeting history via Gemini / MySQL.
                </div>

                <div>
                    <div class="fw-semibold mb-2 text-white d-flex align-items-center justify-content-between" style="font-size:12.5px;">
                        <span>Live Transcript</span>
                        <button type="button" id="mmLiveCaptionBtn" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:11px;" onclick="RoomUI.toggleLiveCaptions()">Start Mic Captions</button>
                    </div>
                    <div id="mmLiveTranscriptFeed" class="d-grid gap-2" style="font-size:12px;">
                        <?php foreach (array_slice($transcript, 0, 5) as $tr): ?>
                            <div class="p-2 rounded-2" style="background:#0F172A;">
                                <span class="fw-semibold" style="color:<?= e($tr['speaker_color']) ?>;"><?= e($tr['speaker_name']) ?></span>
                                <span class="text-secondary ms-1"><?= e($tr['timestamp_label']) ?></span>
                                <div class="text-light mt-1"><?= e($tr['spoken_text']) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($transcript)): ?>
                            <div id="mmNoTranscriptHint" class="text-secondary">Click "Start Mic Captions" to stream live speech into MySQL transcripts.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <form class="p-3 border-top" style="border-color:rgba(148,163,184,0.14) !important;" onsubmit="event.preventDefault(); RoomUI.askAi(this);">
                <div class="d-flex gap-2">
                    <input type="text" class="mm-dark-input" placeholder="Ask AI about this meeting...">
                    <button type="submit" class="btn-mm-ai px-3"><i data-lucide="sparkles" style="width:14px;height:14px;"></i></button>
                </div>
            </form>
        </aside>

        <!-- Live Polls Panel -->
        <aside id="panel-polls" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white d-flex align-items-center gap-2">
                    <i data-lucide="bar-chart-2" style="width:16px;height:16px;color:#38BDF8;"></i> Live Meeting Polls
                </div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-grid gap-3 align-content-start">
                <?php if (!$isGuest): ?>
                <form onsubmit="event.preventDefault(); RoomUI.createPoll(this);" class="p-3 rounded-3 d-grid gap-2" style="background:#0F172A;border:1px solid rgba(148,163,184,0.16);">
                    <div class="fw-semibold text-white" style="font-size:12.5px;">Create Quick Poll</div>
                    <input type="text" name="question" class="mm-dark-input" placeholder="Ask a question..." required>
                    <input type="text" name="opt1" class="mm-dark-input" placeholder="Option 1" required>
                    <input type="text" name="opt2" class="mm-dark-input" placeholder="Option 2" required>
                    <input type="text" name="opt3" class="mm-dark-input" placeholder="Option 3 (optional)">
                    <button type="submit" class="btn-mm-primary btn-sm">Launch Poll</button>
                </form>
                <?php endif; ?>
                <div id="mmPollsList" class="d-grid gap-3"></div>
            </div>
        </aside>

        <!-- Meeting Details Panel -->
        <aside id="panel-details" class="mm-room-panel d-none">
            <div class="mm-room-panel-header">
                <div class="fw-semibold text-white">Meeting Details</div>
                <button type="button" class="btn btn-sm text-secondary" onclick="RoomUI.closePanels()"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </div>
            <div class="mm-room-panel-body d-grid gap-3 align-content-start" style="font-size:13px;">
                <div><div class="text-secondary" style="font-size:11.5px;">Meeting Title</div><div class="fw-semibold text-white"><?= e($meeting['title']) ?></div></div>
                <div><div class="text-secondary" style="font-size:11.5px;">Meeting ID</div><div class="fw-semibold text-white"><?= e($meeting['id']) ?></div></div>
                <div>
                    <div class="text-secondary" style="font-size:11.5px;">Invitation Link</div>
                    <div class="p-2 rounded-2 mt-1 text-break" style="background:#1E293B;font-size:12px;"><?= e($meeting['invite_link']) ?></div>
                    <button type="button" class="btn-mm-primary btn-sm w-100 mt-2" onclick="MeetMind.copyText('<?= e($meeting['invite_link']) ?>','Meeting link copied!')">Copy Meeting Link</button>
                </div>
                <div><div class="text-secondary" style="font-size:11.5px;">Passcode</div><div class="fw-semibold text-white"><?= e($meeting['meeting_password'] ?: 'None required') ?></div></div>
                <div><div class="text-secondary" style="font-size:11.5px;">Host</div><div class="text-white"><?= e($meeting['host']) ?></div></div>
            </div>
        </aside>
    </div>

    <!-- Bottom Meeting Controls Toolbar -->
    <footer class="mm-room-controls">
        <div class="d-none d-lg-flex align-items-center gap-2 text-secondary" style="font-size:12.5px;">
            <span class="fw-semibold text-white"><?= e($meeting['id']) ?></span>
            <span>·</span>
            <span>LiveKit Ready</span>
        </div>

        <div class="mm-ctrl-group mx-auto">
            <button type="button" id="ctrlMicBtn" class="mm-ctrl-btn" title="Mute / Unmute Mic" onclick="RoomUI.toggleMic()"><i data-lucide="mic" style="width:19px;height:19px;"></i></button>
            <button type="button" id="ctrlCamBtn" class="mm-ctrl-btn" title="Start / Stop Camera" onclick="RoomUI.toggleCam()"><i data-lucide="video" style="width:19px;height:19px;"></i></button>
            <button type="button" id="ctrlShareBtn" class="mm-ctrl-btn" title="Share Screen" onclick="RoomUI.toggleScreenShare()"><i data-lucide="monitor-up" style="width:19px;height:19px;"></i></button>
            <button type="button" id="ctrlHandBtn" class="mm-ctrl-btn" title="Raise Hand" onclick="RoomUI.toggleHand()"><i data-lucide="hand" style="width:19px;height:19px;"></i></button>

            <div class="dropup">
                <button type="button" class="mm-ctrl-btn" data-bs-toggle="dropdown" title="Send Reaction"><i data-lucide="smile" style="width:19px;height:19px;"></i></button>
                <div class="dropdown-menu p-2 bg-dark border-secondary">
                    <div class="d-flex gap-1">
                        <?php foreach (['👍','👏','❤️','🎉','🔥','💡'] as $emoji): ?>
                            <button type="button" class="btn btn-sm btn-dark fs-5" onclick="RoomUI.sendReaction('<?= $emoji ?>')"><?= $emoji ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <button type="button" class="mm-ctrl-btn" title="Participants" onclick="RoomUI.togglePanel('participants')"><i data-lucide="users" style="width:19px;height:19px;"></i></button>
            <button type="button" class="mm-ctrl-btn" title="Meeting Chat" onclick="RoomUI.togglePanel('chat')"><i data-lucide="message-square" style="width:19px;height:19px;"></i></button>
            <button type="button" class="mm-ctrl-btn" title="Live Polls" onclick="RoomUI.togglePanel('polls')"><i data-lucide="bar-chart-2" style="width:19px;height:19px;"></i></button>
            <?php if (!$isGuest): ?>
                <button type="button" id="ctrlRecordBtn" class="mm-ctrl-btn" title="Record Meeting" onclick="RoomUI.toggleRecording()"><i data-lucide="disc" style="width:19px;height:19px;"></i></button>
            <?php endif; ?>
            <button type="button" class="mm-ctrl-btn active-ai" title="AI Assistant" onclick="RoomUI.togglePanel('ai')"><i data-lucide="sparkles" style="width:19px;height:19px;"></i></button>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="<?= e($exitUrl) ?>" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">Leave</a>
            <?php if (!$isGuest): ?>
                <button type="button" class="mm-ctrl-btn danger-pill" onclick="RoomUI.endMeeting('<?= e($meeting['id']) ?>')">
                    <i data-lucide="phone-off" style="width:16px;height:16px;"></i>
                    <span class="d-none d-sm-inline">End</span>
                </button>
            <?php endif; ?>
        </div>
    </footer>
</div>
