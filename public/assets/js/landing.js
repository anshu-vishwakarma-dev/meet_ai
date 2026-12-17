window.LandingUI = (() => {
    let demoMic = true;
    let demoCam = true;
    let demoShare = false;

    function showResult(data) {
        const m = data.meeting;
        if (!m) return;
        const box = document.getElementById('landingResultBox');
        document.getElementById('resMeetingCode').textContent = m.id;
        document.getElementById('resMeetingTitle').textContent = m.title;
        document.getElementById('resMeetingWhen').textContent = `${m.date} · ${m.time} – ${m.end_time} (${m.duration})`;
        document.getElementById('resInviteLink').value = m.invite_link;
        document.getElementById('resJoinBtn').href = `${window.MM_BASE || ''}/join?id=${encodeURIComponent(m.id)}`;

        const shareText = `Join my MeetMind AI meeting:\n*${m.title}*\nDate: ${m.date} at ${m.time}\nLink: ${m.invite_link}`;
        document.getElementById('resWaShareBtn').href = `https://wa.me/?text=${encodeURIComponent(shareText)}`;

        const waEl = document.getElementById('resWaStatus');
        if (data.whatsapp) {
            waEl.innerHTML = data.whatsapp.sent > 0
                ? `<span class="text-success fw-semibold">✓ WhatsApp notification sent automatically (${data.whatsapp.sent})</span>`
                : `<span class="text-warning">WhatsApp alert: ${(data.whatsapp.errors || []).join('; ')}</span>`;
        } else {
            waEl.innerHTML = '';
        }

        box.classList.remove('d-none');
        if (window.lucide) lucide.createIcons({ nodes: [box] });
    }

    function joinByCode() {
        const raw = (document.getElementById('landingJoinCode')?.value || '').trim();
        if (!raw) return;
        const match = raw.match(/MM-\d+/i);
        const code = match ? match[0].toUpperCase() : raw;
        location.href = `${window.MM_BASE || ''}/join?id=${encodeURIComponent(code)}`;
    }

    function updateDemoHostLabel() {
        const lbl = document.getElementById('demoHostState');
        const tile = document.getElementById('demoTileHost');
        if (!lbl || !tile) return;
        if (demoShare) {
            lbl.textContent = 'Host · Sharing Screen';
        } else {
            lbl.textContent = `Host · ${demoMic ? 'Mic On' : 'Mic Muted'} · ${demoCam ? 'Cam On' : 'Cam Off'}`;
        }
        tile.classList.toggle('speaking', demoMic);
    }

    function toggleDemoMic() {
        demoMic = !demoMic;
        document.getElementById('demoMicBtn')?.classList.toggle('btn-danger', !demoMic);
        updateDemoHostLabel();
    }

    function toggleDemoCam() {
        demoCam = !demoCam;
        document.getElementById('demoCamBtn')?.classList.toggle('btn-danger', !demoCam);
        updateDemoHostLabel();
    }

    function toggleDemoShare() {
        demoShare = !demoShare;
        document.getElementById('demoShareBtn')?.classList.toggle('btn-primary', demoShare);
        updateDemoHostLabel();
    }

    function spawnDemoEmoji(emoji) {
        const box = document.getElementById('mmInteractiveShowcase');
        if (!box) return;
        const el = document.createElement('div');
        el.className = 'mm-demo-float-emoji';
        el.style.left = `${22 + Math.random() * 55}%`;
        el.textContent = emoji;
        box.appendChild(el);
        setTimeout(() => el.remove(), 1800);
    }

    function initScrollAnimations() {
        const reveals = document.querySelectorAll('.mm-reveal');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.14 });
            reveals.forEach(el => observer.observe(el));
        } else {
            reveals.forEach(el => el.classList.add('is-visible'));
        }

        const bar = document.getElementById('mmScrollProgress');
        const backTop = document.getElementById('mmBackToTop');
        window.addEventListener('scroll', () => {
            const docH = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docH > 0 ? Math.min(100, (window.scrollY / docH) * 100) : 0;
            if (bar) bar.style.width = `${pct.toFixed(1)}%`;
            backTop?.classList.toggle('show', window.scrollY > 420);
        }, { passive: true });
    }

    function initDemoTabsAndPricing() {
        const titles = {
            room: 'MeetMind AI Live Room',
            notes: 'Gemini AI Meeting Notes',
            transcript: 'Live Speaker Transcript',
            tasks: 'Action Items Kanban',
        };
        document.querySelectorAll('.mm-demo-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.mm-demo-tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const key = btn.dataset.demo;
                document.getElementById('demoWindowTitle').textContent = titles[key] || 'MeetMind AI';
                document.querySelectorAll('.demo-pane').forEach(p => {
                    p.classList.toggle('d-none', p.dataset.demoPane !== key);
                });
            });
        });

        document.querySelectorAll('.billing-cycle-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.billing-cycle-btn').forEach(b => {
                    const active = b === btn;
                    b.classList.toggle('btn-mm-primary', active);
                    b.classList.toggle('btn-mm-secondary', !active);
                });
                const cycle = btn.dataset.cycle;
                document.querySelectorAll('.js-plan-price').forEach(el => {
                    const val = cycle === 'annual' ? el.dataset.annual : el.dataset.monthly;
                    el.textContent = `$${Math.round(Number(val))}`;
                });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initScrollAnimations();
        initDemoTabsAndPricing();

        document.querySelectorAll('#landingHubTabs .mm-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#landingHubTabs .mm-tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const tab = btn.dataset.tab;
                document.getElementById('landingScheduleForm').classList.toggle('d-none', tab !== 'schedule');
                document.getElementById('landingInstantForm').classList.toggle('d-none', tab !== 'instant');
            });
        });

        document.getElementById('landingScheduleForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(e.currentTarget);
            const payload = Object.fromEntries(fd.entries());
            try {
                const res = await MeetMind.api(`${window.MM_BASE || ''}/public-meeting/schedule`, payload);
                showResult(res);
                MeetMind.toast(res.message || 'Meeting scheduled!', 'success');
            } catch (err) {
                MeetMind.toast(err.message, 'danger');
            }
        });

        document.getElementById('landingInstantForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(e.currentTarget);
            const payload = Object.fromEntries(fd.entries());
            try {
                const res = await MeetMind.api(`${window.MM_BASE || ''}/public-meeting/instant`, payload);
                showResult(res);
                MeetMind.toast(res.message || 'Instant meeting ready!', 'success');
            } catch (err) {
                MeetMind.toast(err.message, 'danger');
            }
        });
    });

    return { joinByCode, toggleDemoMic, toggleDemoCam, toggleDemoShare, spawnDemoEmoji };
})();
