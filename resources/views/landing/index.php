<?php $pageScripts = ['js/landing.js?v=3']; ?>

<!-- Top Scroll Progress Indicator -->
<div id="mmScrollProgress" class="mm-scroll-progress"></div>

<!-- Top Navigation -->
<header class="mm-landing-nav d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a href="<?= e(url('/')) ?>" class="d-flex align-items-center gap-2 text-decoration-none" style="color:var(--mm-text);">
            <span class="mm-brand-mark" style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#5146E5,#8B5CF6);display:inline-flex;align-items:center;justify-content:center;color:#fff;">
                <i data-lucide="brain-circuit" style="width:19px;height:19px;"></i>
            </span>
            <span style="font-family:Manrope,sans-serif;font-weight:800;font-size:19px;">MeetMind <span style="color:var(--mm-primary);">AI</span></span>
        </a>

        <nav class="d-none d-lg-flex align-items-center gap-4" style="font-size:13.5px;font-weight:600;">
            <a href="#schedule-hub" style="color:var(--mm-text-secondary);">Schedule &amp; Share</a>
            <a href="#room-preview" style="color:var(--mm-text-secondary);">Interactive Demo</a>
            <a href="#how-it-works" style="color:var(--mm-text-secondary);">How It Works</a>
            <a href="#features" style="color:var(--mm-text-secondary);">Features</a>
            <a href="#pricing" style="color:var(--mm-text-secondary);">Pricing</a>
            <a href="#faq" style="color:var(--mm-text-secondary);">FAQ</a>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-mm-icon" onclick="MeetMind.toggleTheme()" title="Toggle Theme">
                <i data-lucide="sun-moon" style="width:17px;height:17px;"></i>
            </button>
            <?php if (!empty($user)): ?>
                <a href="<?= e(url('/dashboard')) ?>" class="btn-mm-primary">
                    <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i>
                    <span>Open Workspace</span>
                </a>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>" class="btn-mm-secondary">Sign In</a>
                <a href="<?= e(url('/register')) ?>" class="btn-mm-primary d-none d-sm-inline-flex">Create Workspace</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Hero + Interactive Schedule & Share Hub -->
<section class="mm-landing-hero" id="schedule-hub">
    <div class="container">
        <div class="row g-5 align-items-center">
            <!-- Left Hero Copy + Join by Code + Default Meeting Visual -->
            <div class="col-lg-6">
                <span class="mm-badge mm-badge-ai mb-3 px-3 py-2">
                    <i data-lucide="sparkles" style="width:13px;height:13px;"></i>
                    Meet. Discuss. Understand. Execute.
                </span>
                <h1 class="mm-hero-title mb-3">
                    Schedule meetings, share links &amp; <span class="mm-hero-gradient">meet with AI clarity.</span>
                </h1>
                <p class="mb-4" style="font-size:15.5px;color:var(--mm-text-secondary);max-width:520px;">
                    Create a meeting in seconds, send automatic WhatsApp invites with exact date &amp; time, share instant join links, and capture Gemini AI summaries.
                </p>

                <!-- Join by Code Bar -->
                <div id="join-by-code" class="p-3 rounded-4 border mb-4" style="background:var(--mm-card);border-color:var(--mm-border) !important;max-width:500px;">
                    <div class="fw-semibold mb-2 d-flex align-items-center gap-2" style="font-size:13px;">
                        <i data-lucide="key-round" style="width:14px;height:14px;color:var(--mm-primary);"></i>
                        <span>Already have a Meeting Code or Invite Link?</span>
                    </div>
                    <form class="d-flex gap-2" onsubmit="event.preventDefault(); LandingUI.joinByCode();">
                        <input type="text" id="landingJoinCode" class="mm-input" placeholder="Paste link or enter MM-XXXX" required>
                        <button type="submit" class="btn-mm-primary px-4">Join</button>
                    </form>
                </div>

                <!-- Default Hero Meeting Image -->
                <div class="mm-media-frame" style="max-width:500px;height:210px;">
                    <img src="<?= e(asset('images/hero-meeting.jpg')) ?>" alt="Team collaborating in a MeetMind AI video meeting">
                </div>
            </div>

            <!-- Right Schedule & Instant Share Card -->
            <div class="col-lg-6">
                <div class="mm-hub-card">
                    <div class="px-4 pt-3 border-bottom d-flex align-items-center justify-content-between" style="border-color:var(--mm-border) !important;">
                        <div class="mm-tabs border-0" id="landingHubTabs">
                            <button type="button" class="mm-tab-btn active" data-tab="schedule">
                                <i data-lucide="calendar-plus" style="width:15px;height:15px;"></i> Schedule &amp; Share
                            </button>
                            <button type="button" class="mm-tab-btn" data-tab="instant">
                                <i data-lucide="zap" style="width:15px;height:15px;"></i> Instant Link
                            </button>
                        </div>
                    </div>

                    <div class="p-4">
                        <!-- Tab 1: Schedule & Share -->
                        <form id="landingScheduleForm" class="d-grid gap-3">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <label class="mm-label">Your Name *</label>
                                    <input type="text" name="host_name" class="mm-input" value="<?= e($user['name'] ?? '') ?>" placeholder="Enter your name" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="mm-label">Meeting Title *</label>
                                    <input type="text" name="title" class="mm-input" placeholder="e.g., Project Kickoff" required>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-sm-4">
                                    <label class="mm-label">Date *</label>
                                    <input type="date" name="meeting_date" class="mm-input" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="mm-label">Start Time *</label>
                                    <input type="time" name="start_time" class="mm-input" value="<?= date('H:i', strtotime('+30 minutes')) ?>" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="mm-label">Duration</label>
                                    <select name="duration_minutes" class="mm-select">
                                        <option value="15">15 min</option>
                                        <option value="30">30 min</option>
                                        <option value="45" selected>45 min</option>
                                        <option value="60">60 min</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="mm-label">WhatsApp Number(s) for Notification (Optional)</label>
                                <input type="text" name="whatsapp_numbers" class="mm-input" placeholder="e.g., 8090910253 or comma-separated numbers">
                            </div>

                            <div>
                                <label class="mm-label">Agenda / Message (Optional)</label>
                                <textarea name="description" rows="2" class="mm-textarea" placeholder="Add meeting notes or agenda..."></textarea>
                            </div>

                            <button type="submit" class="btn-mm-primary w-100 py-2">
                                <i data-lucide="send" style="width:16px;height:16px;"></i>
                                <span>Schedule Meeting &amp; Get Share Link</span>
                            </button>
                        </form>

                        <!-- Tab 2: Instant Meeting Link -->
                        <form id="landingInstantForm" class="d-none d-grid gap-3">
                            <div>
                                <label class="mm-label">Your Name *</label>
                                <input type="text" name="host_name" class="mm-input" value="<?= e($user['name'] ?? '') ?>" placeholder="Enter your name" required>
                            </div>
                            <div>
                                <label class="mm-label">Meeting Topic (Optional)</label>
                                <input type="text" name="title" class="mm-input" placeholder="e.g., Quick Sync Call">
                            </div>
                            <div>
                                <label class="mm-label">Send Link on WhatsApp (Optional)</label>
                                <input type="text" name="whatsapp_numbers" class="mm-input" placeholder="e.g., 8090910253">
                            </div>
                            <button type="submit" class="btn-mm-ai w-100 py-2 justify-content-center">
                                <i data-lucide="zap" style="width:16px;height:16px;"></i>
                                <span>Create Instant Link Now</span>
                            </button>
                        </form>

                        <!-- Generated Link & Share Output Box -->
                        <div id="landingResultBox" class="d-none mt-4 p-3 rounded-4 border" style="background:var(--mm-surface-subtle);border-color:var(--mm-primary) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="mm-badge mm-badge-success"><i data-lucide="check-circle-2" style="width:13px;height:13px;"></i> Ready to Share</span>
                                <span id="resMeetingCode" class="fw-bold" style="font-size:13px;"></span>
                            </div>
                            <div id="resMeetingTitle" class="fw-bold mb-1" style="font-size:15px;"></div>
                            <div id="resMeetingWhen" class="mb-2" style="font-size:12.5px;color:var(--mm-text-secondary);"></div>
                            <div id="resWaStatus" class="mb-2" style="font-size:12px;"></div>

                            <div class="d-flex gap-2 mb-3">
                                <input id="resInviteLink" type="text" class="mm-input" readonly>
                                <button type="button" class="btn-mm-primary px-3" onclick="MeetMind.copyText(document.getElementById('resInviteLink').value, 'Meeting link copied!')">Copy</button>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a id="resJoinBtn" href="#" class="btn-mm-primary btn-sm flex-grow-1">
                                    <i data-lucide="video" style="width:14px;height:14px;"></i> Join Meeting Room
                                </a>
                                <a id="resWaShareBtn" href="#" target="_blank" class="btn-mm-secondary btn-sm flex-grow-1" style="color:#16A34A;border-color:rgba(22,163,74,0.35);">
                                    <i data-lucide="share-2" style="width:14px;height:14px;"></i> Share on WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Product Explorer Showcase (With Real Meeting Images) -->
<section id="room-preview" class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5 mm-reveal mm-reveal-left">
                <span class="mm-badge mm-badge-primary mb-2">Interactive Preview</span>
                <h2 class="mb-3" style="font-size:30px;">Explore every MeetMind experience</h2>
                <p class="mb-4" style="color:var(--mm-text-secondary);font-size:14.5px;">
                    Switch tabs below or test the live room controls inside the preview to see how video calls, AI notes, transcripts, and tasks work together.
                </p>

                <div class="d-grid gap-2">
                    <button type="button" class="mm-demo-tab-btn active" data-demo="room">
                        <i data-lucide="video" style="width:17px;height:17px;"></i>
                        <div><div>Live Video Room</div><div style="font-size:11.5px;font-weight:500;opacity:0.8;">Interactive mic, cam, screen share &amp; reactions</div></div>
                    </button>
                    <button type="button" class="mm-demo-tab-btn" data-demo="notes">
                        <i data-lucide="sparkles" style="width:17px;height:17px;"></i>
                        <div><div>Gemini AI Meeting Notes</div><div style="font-size:11.5px;font-weight:500;opacity:0.8;">Executive summary, decisions &amp; action items</div></div>
                    </button>
                    <button type="button" class="mm-demo-tab-btn" data-demo="transcript">
                        <i data-lucide="file-text" style="width:17px;height:17px;"></i>
                        <div><div>Speaker Transcripts</div><div style="font-size:11.5px;font-weight:500;opacity:0.8;">Timestamps, highlights &amp; TXT/PDF export</div></div>
                    </button>
                    <button type="button" class="mm-demo-tab-btn" data-demo="tasks">
                        <i data-lucide="kanban" style="width:17px;height:17px;"></i>
                        <div><div>Kanban Action Items</div><div style="font-size:11.5px;font-weight:500;opacity:0.8;">Task tracking directly from meetings</div></div>
                    </button>
                </div>
            </div>

            <div class="col-lg-7 mm-reveal mm-reveal-right">
                <div id="mmInteractiveShowcase" class="mm-room-showcase">
                    <!-- Mockup Header -->
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom" style="border-color:rgba(148,163,184,0.16) !important;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#EF4444;"></span>
                            <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#F59E0B;"></span>
                            <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#16A34A;"></span>
                            <span id="demoWindowTitle" class="ms-2 fw-semibold" style="font-size:13px;">MeetMind AI Live Room</span>
                        </div>
                        <span class="mm-badge mm-badge-ai"><i data-lucide="sparkles" style="width:12px;height:12px;"></i> Live Preview</span>
                    </div>

                    <!-- Demo Pane 1: Live Video Room with Real Default Meeting Images -->
                    <div class="demo-pane" data-demo-pane="room">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div id="demoTileHost" class="mm-preview-tile speaking">
                                    <img src="<?= e(asset('images/video-call-preview.jpg')) ?>" alt="Host live video preview">
                                    <span id="demoHostState" class="mm-preview-tile-label">Host · Mic On · Cam On</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mm-preview-tile">
                                    <img src="<?= e(asset('images/hero-meeting.jpg')) ?>" alt="Team participants video preview">
                                    <span class="mm-preview-tile-label">Team Room · HD Connected</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2 rounded-3" style="background:rgba(15,23,42,0.85);border:1px solid rgba(148,163,184,0.16);">
                            <div class="d-flex gap-2">
                                <button type="button" id="demoMicBtn" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.toggleDemoMic()" title="Test Mic"><i data-lucide="mic" style="width:15px;height:15px;color:#4ADE80;"></i></button>
                                <button type="button" id="demoCamBtn" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.toggleDemoCam()" title="Test Cam"><i data-lucide="video" style="width:15px;height:15px;color:#38BDF8;"></i></button>
                                <button type="button" id="demoShareBtn" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.toggleDemoShare()" title="Test Screen Share"><i data-lucide="monitor-up" style="width:15px;height:15px;"></i></button>
                                <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.spawnDemoEmoji('👍')">👍</button>
                                <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.spawnDemoEmoji('🚀')">🚀</button>
                                <button type="button" class="btn btn-sm btn-dark border-secondary" onclick="LandingUI.spawnDemoEmoji('✨')">✨</button>
                            </div>
                            <button type="button" class="btn-mm-primary btn-sm" onclick="document.getElementById('schedule-hub').scrollIntoView({behavior:'smooth'})">Launch Real Room →</button>
                        </div>
                    </div>

                    <!-- Demo Pane 2: AI Notes -->
                    <div class="demo-pane d-none" data-demo-pane="notes">
                        <div class="mm-media-frame mb-3" style="height:175px;border-color:rgba(148,163,184,0.2);">
                            <img src="<?= e(asset('images/team-collaboration.jpg')) ?>" alt="Team reviewing AI meeting notes">
                        </div>
                        <div class="p-3 rounded-3" style="background:rgba(139,92,246,0.14);border:1px solid rgba(139,92,246,0.3);">
                            <div class="fw-semibold mb-1" style="color:#DDD6FE;font-size:13px;">Executive Summary (Gemini AI)</div>
                            <div style="font-size:12.5px;color:#E2E8F0;">Every recorded discussion is synthesized into structured key decisions, follow-up questions, and human-approved action items.</div>
                        </div>
                    </div>

                    <!-- Demo Pane 3: Transcripts -->
                    <div class="demo-pane d-none" data-demo-pane="transcript">
                        <div class="d-grid gap-2" style="font-size:12.5px;">
                            <div class="p-3 rounded-3" style="background:#1E293B;"><span class="text-info fw-semibold">Host [00:01:12]</span> — Live microphone speech streams directly into searchable MySQL transcripts.</div>
                            <div class="p-3 rounded-3" style="background:#1E293B;"><span style="color:#A78BFA;" class="fw-semibold">Guest [00:02:40]</span> — Click any timestamp to jump to that exact recording moment or highlight quotes.</div>
                        </div>
                    </div>

                    <!-- Demo Pane 4: Kanban Tasks -->
                    <div class="demo-pane d-none" data-demo-pane="tasks">
                        <div class="row g-2" style="font-size:12px;">
                            <div class="col-4"><div class="p-2 rounded-3" style="background:#1E293B;"><div class="fw-semibold text-warning mb-1">To Do</div><div class="p-2 rounded-2" style="background:#0F172A;">Review AI notes</div></div></div>
                            <div class="col-4"><div class="p-2 rounded-3" style="background:#1E293B;"><div class="fw-semibold text-info mb-1">In Progress</div><div class="p-2 rounded-2" style="background:#0F172A;">Share summary</div></div></div>
                            <div class="col-4"><div class="p-2 rounded-3" style="background:#1E293B;"><div class="fw-semibold text-success mb-1">Completed</div><div class="p-2 rounded-2" style="background:#0F172A;">Schedule kickoff</div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works: Meet -> Discuss -> Understand -> Execute -->
<section id="how-it-works" class="py-5" style="background:var(--mm-surface-subtle);">
    <div class="container">
        <div class="text-center mb-5 mm-reveal">
            <span class="mm-badge mm-badge-ai mb-2">Workflow</span>
            <h2 style="font-size:30px;">Meet. Discuss. Understand. Execute.</h2>
            <p class="mb-0" style="color:var(--mm-text-secondary);">Four seamless steps from scheduling to completed action items</p>
        </div>

        <div class="row g-4">
            <?php
            $steps = [
                ['01', 'Meet', 'Schedule or create an instant room and send automatic WhatsApp invites with your clickable link.', 'calendar-plus'],
                ['02', 'Discuss', 'Host crystal-clear LiveKit HD video calls with screen sharing, live chat, and emoji reactions.', 'video'],
                ['03', 'Understand', 'Capture live mic transcripts and generate structured Gemini AI executive summaries in one click.', 'sparkles'],
                ['04', 'Execute', 'Approve AI-extracted action items into your Kanban task board and track completion.', 'check-square'],
            ];
            foreach ($steps as $idx => [$num, $title, $desc, $ico]):
            ?>
                <div class="col-sm-6 col-lg-3 mm-reveal" style="transition-delay:<?= $idx * 80 ?>ms;">
                    <div class="mm-step-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="mm-step-num"><?= $num ?></span>
                            <i data-lucide="<?= $ico ?>" style="width:20px;height:20px;color:var(--mm-primary);"></i>
                        </div>
                        <h5 class="mb-2" style="font-size:17px;"><?= $title ?></h5>
                        <p class="mb-0" style="font-size:13.5px;color:var(--mm-text-secondary);"><?= $desc ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8 Complete Features (Static Clean Cards, No Hover Animation) -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5 mm-reveal">
            <span class="mm-badge mm-badge-primary mb-2">Platform Capabilities</span>
            <h2 style="font-size:30px;">Everything your team needs in one place</h2>
            <p class="mb-0" style="color:var(--mm-text-secondary);">Built on Core PHP, MySQL, LiveKit Cloud, Gemini AI, and Wapzapp</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['1-Click Link & Code Join', 'Share meeting links or MM-XXXX codes so guests join seamlessly with pre-join camera & mic checks.', 'link', 'var(--mm-primary-soft)', 'var(--mm-primary)'],
                ['Wapzapp WhatsApp Alerts', 'Send formatted WhatsApp invitations with date, 12h time, agenda, passcode, and join link automatically.', 'message-circle', 'var(--mm-success-soft)', 'var(--mm-success)'],
                ['LiveKit HD Video Rooms', 'Adaptive 1/2/2×2/paginated video grid, active speaker rings, screen sharing, and floating reactions.', 'video', 'rgba(14,165,233,0.12)', '#0EA5E9'],
                ['Gemini AI Summaries', 'Generate executive summaries, discussion points, decisions, and Q&A powered by Gemini AI.', 'sparkles', 'var(--mm-ai-soft)', 'var(--mm-ai)'],
                ['Speaker Transcripts', 'Searchable transcripts with live browser mic captions, important highlights, and TXT/PDF export.', 'file-text', 'var(--mm-primary-soft)', 'var(--mm-primary)'],
                ['Kanban Action Items', 'Convert AI suggestions into tracked tasks across List, drag-and-drop Kanban, and Calendar views.', 'check-square', 'var(--mm-warning-soft)', '#D97706'],
                ['Drag & Drop Calendar', 'Full Month, 7-Day Week, and Day calendar views with quick-create slots and instant rescheduling.', 'calendar-days', 'var(--mm-success-soft)', 'var(--mm-success)'],
                ['RBAC & Super Admin', 'Role-based workspace permissions, light/dark themes, analytics charts, and multi-tenant admin control.', 'shield-check', 'var(--mm-ai-soft)', 'var(--mm-ai)'],
            ];
            foreach ($features as $idx => [$ftTitle, $ftDesc, $ftIcon, $ftBg, $ftCol]):
            ?>
                <div class="col-sm-6 col-lg-3 mm-reveal" style="transition-delay:<?= ($idx % 4) * 70 ?>ms;">
                    <div class="mm-feature-card">
                        <span class="mm-stat-icon mb-3" style="background:<?= $ftBg ?>;color:<?= $ftCol ?>;"><i data-lucide="<?= $ftIcon ?>" style="width:20px;height:20px;"></i></span>
                        <h5 class="mb-2" style="font-size:16px;"><?= e($ftTitle) ?></h5>
                        <p class="mb-0" style="font-size:13px;color:var(--mm-text-secondary);"><?= e($ftDesc) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Dynamic Pricing Plans (from MySQL subscription_plans) -->
<section id="pricing" class="py-5" style="background:var(--mm-surface-subtle);">
    <div class="container">
        <div class="text-center mb-4 mm-reveal">
            <span class="mm-badge mm-badge-primary mb-2">Pricing</span>
            <h2 style="font-size:30px;">Simple, transparent plans</h2>
            <p class="mb-3" style="color:var(--mm-text-secondary);">Start free or upgrade as your organization scales</p>

            <div class="d-inline-flex align-items-center gap-2 p-1 rounded-pill border" style="background:var(--mm-card);border-color:var(--mm-border) !important;">
                <button type="button" class="btn-mm-primary btn-sm rounded-pill px-3 billing-cycle-btn" data-cycle="monthly">Monthly</button>
                <button type="button" class="btn-mm-secondary btn-sm rounded-pill px-3 border-0 billing-cycle-btn" data-cycle="annual">Annual (Save 20%)</button>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($plans as $idx => $pl):
                $monthly = (float) $pl['price_monthly'];
                $annual = round($monthly * 0.8, 2);
                $isFeatured = ($pl['name'] === 'Business Pro');
            ?>
                <div class="col-md-4 mm-reveal" style="transition-delay:<?= $idx * 80 ?>ms;">
                    <div class="mm-pricing-card <?= $isFeatured ? 'featured' : '' ?> d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 style="font-size:19px;"><?= e($pl['name']) ?></h4>
                                <?php if ($isFeatured): ?><span class="mm-badge mm-badge-ai">Popular</span><?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <span class="js-plan-price" data-monthly="<?= $monthly ?>" data-annual="<?= $annual ?>" style="font-family:Manrope,sans-serif;font-size:34px;font-weight:800;color:var(--mm-primary);">$<?= number_format($monthly, 0) ?></span>
                                <span style="font-size:13px;color:var(--mm-text-secondary);">/month</span>
                            </div>
                            <ul class="list-unstyled d-grid gap-2 mb-4" style="font-size:13.5px;">
                                <li class="d-flex align-items-center gap-2"><i data-lucide="check" style="width:15px;height:15px;color:var(--mm-success);"></i> Meetings: <strong><?= e($pl['meetings_limit']) ?></strong></li>
                                <li class="d-flex align-items-center gap-2"><i data-lucide="check" style="width:15px;height:15px;color:var(--mm-success);"></i> Up to <strong><?= (int) $pl['participants_limit'] ?></strong> participants</li>
                                <li class="d-flex align-items-center gap-2"><i data-lucide="check" style="width:15px;height:15px;color:var(--mm-success);"></i> <strong><?= (int) $pl['storage_limit_gb'] ?> GB</strong> encrypted storage</li>
                                <li class="d-flex align-items-center gap-2"><i data-lucide="check" style="width:15px;height:15px;color:var(--mm-success);"></i> <strong><?= number_format((int) $pl['ai_token_limit']) ?></strong> AI tokens/mo</li>
                            </ul>
                        </div>
                        <a href="<?= e(url('/register')) ?>" class="<?= $isFeatured ? 'btn-mm-primary' : 'btn-mm-secondary' ?> w-100 py-2">Get Started</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Interactive FAQ Section -->
<section id="faq" class="py-5">
    <div class="container" style="max-width:820px;">
        <div class="text-center mb-4 mm-reveal">
            <span class="mm-badge mm-badge-ai mb-2">FAQ</span>
            <h2 style="font-size:28px;">Frequently Asked Questions</h2>
        </div>

        <div class="accordion mm-reveal" id="landingFaqAccordion">
            <?php
            $faqs = [
                ['Can guests join a meeting without creating an account?', 'Yes. Anyone with the shared invite link (/join?id=MM-XXXX) or meeting code can test their camera/mic, enter their display name, and join the live video room directly.'],
                ['How do WhatsApp meeting notifications work?', 'When scheduling a meeting from the landing page, calendar, or workspace, enter one or more WhatsApp numbers. MeetMind AI sends the formatted date, 12-hour time, agenda, and clickable join link via Wapzapp automatically.'],
                ['Does MeetMind AI generate summaries automatically?', 'Yes. Live captions can stream into MySQL transcripts during the call, and Gemini AI synthesizes executive summaries, key decisions, and suggested action items when you end or refresh notes.'],
                ['Can teams manage tasks and schedules in one place?', 'Yes. Approved AI action items flow into the Task Board (List, Kanban, Calendar views), and all meetings sync with the interactive Month/Week/Day calendar.'],
            ];
            foreach ($faqs as $i => [$q, $a]):
            ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqCol<?= $i ?>">
                            <?= e($q) ?>
                        </button>
                    </h2>
                    <div id="faqCol<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#landingFaqAccordion">
                        <div class="accordion-body"><?= e($a) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="py-5">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-center text-white mm-reveal" style="background:linear-gradient(135deg,#0F172A 0%,#312E81 60%,#5146E5 100%);">
            <h2 class="text-white mb-2" style="font-size:30px;">Ready to run smarter meetings?</h2>
            <p class="mb-4" style="color:#CBD5E1;max-width:520px;margin:0 auto;">Create an instant meeting link right now or launch your full organization workspace.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="#schedule-hub" class="btn btn-light fw-semibold px-4 py-2">Schedule a Meeting</a>
                <a href="<?= e(url('/register')) ?>" class="btn btn-outline-light fw-semibold px-4 py-2">Create Free Workspace</a>
            </div>
        </div>
    </div>
</section>

<footer class="py-4 border-top" style="border-color:var(--mm-border) !important;">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2" style="font-size:13px;color:var(--mm-text-secondary);">
        <span>© <?= date('Y') ?> MeetMind AI · Meet. Discuss. Understand. Execute.</span>
        <div class="d-flex gap-3">
            <a href="<?= e(url('/login')) ?>">Workspace Login</a>
            <a href="<?= e(url('/register')) ?>">Create Account</a>
            <a href="#schedule-hub">Schedule Meeting</a>
        </div>
    </div>
</footer>

<!-- Floating Back to Top Button -->
<button id="mmBackToTop" type="button" class="mm-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to Top">
    <i data-lucide="arrow-up" style="width:18px;height:18px;"></i>
</button>
