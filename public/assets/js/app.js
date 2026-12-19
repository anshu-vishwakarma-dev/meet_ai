window.MeetMind = (() => {
    const THEME_KEY = 'meetmind_theme';
    const SIDEBAR_KEY = 'meetmind_sidebar_collapsed';

    function applyTheme(mode) {
        const root = document.documentElement;
        let effective = mode;
        if (mode === 'system') {
            effective = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        root.setAttribute('data-theme', effective);
        localStorage.setItem(THEME_KEY, mode);
        document.querySelectorAll('[data-theme-label]').forEach(el => {
            el.textContent = mode.charAt(0).toUpperCase() + mode.slice(1);
        });
        document.querySelectorAll('[data-theme-choice]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.themeChoice === mode);
        });
    }

    function initTheme() {
        const saved = localStorage.getItem(THEME_KEY) || 'light';
        applyTheme(saved);
    }

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
        toast(`Switched to ${current === 'dark' ? 'Light' : 'Dark'} workspace theme`, 'success');
    }

    function initSidebar() {
        const collapsed = localStorage.getItem(SIDEBAR_KEY) === 'true';
        if (collapsed && window.innerWidth >= 992) {
            document.body.classList.add('sidebar-collapsed');
        }

        const collapseBtn = document.getElementById('mmSidebarCollapseBtn');
        const mobileBtn = document.getElementById('mmMobileMenuBtn');
        const sidebar = document.getElementById('mmSidebar');
        const backdrop = document.getElementById('mmSidebarBackdrop');

        collapseBtn?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(SIDEBAR_KEY, document.body.classList.contains('sidebar-collapsed'));
        });

        mobileBtn?.addEventListener('click', () => {
            sidebar?.classList.add('mobile-open');
            backdrop?.classList.add('show');
        });

        backdrop?.addEventListener('click', () => {
            sidebar?.classList.remove('mobile-open');
            backdrop?.classList.remove('show');
        });
    }

    function toast(message, type = 'primary') {
        const container = document.getElementById('mmToastContainer');
        if (!container) return;
        const item = document.createElement('div');
        item.className = `mm-toast mm-toast-${type}`;
        const iconName = type === 'success' ? 'check-circle-2' : type === 'danger' ? 'alert-circle' : type === 'warning' ? 'alert-triangle' : 'info';
        item.innerHTML = `<i data-lucide="${iconName}" style="width:18px;height:18px;flex-shrink:0;margin-top:1px;"></i><div class="flex-grow-1">${message}</div>`;
        container.appendChild(item);
        if (window.lucide) lucide.createIcons({ nodes: [item] });
        setTimeout(() => item.remove(), 3400);
    }

    function copyText(text, label = 'Copied to clipboard') {
        navigator.clipboard?.writeText(text).then(() => toast(label, 'success')).catch(() => {
            toast(label, 'success');
        });
    }

    function confirmAction({ title = 'Are you sure?', text = 'This action cannot be undone.', confirmText = 'Confirm', icon = 'warning' }, onConfirm) {
        if (window.Swal) {
            Swal.fire({
                title,
                text,
                icon,
                showCancelButton: true,
                confirmButtonColor: '#5146E5',
                cancelButtonColor: '#64748B',
                confirmButtonText: confirmText,
            }).then((res) => {
                if (res.isConfirmed && typeof onConfirm === 'function') onConfirm();
            });
        } else if (window.confirm(`${title}\n${text}`)) {
            if (typeof onConfirm === 'function') onConfirm();
        }
    }

    function initGlobalSearch() {
        const input = document.getElementById('mmGlobalSearchInput');
        if (!input) return;
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const q = input.value.trim();
                if (!q) return;
                window.location.href = `${window.MM_BASE || ''}/library?q=${encodeURIComponent(q)}`;
            }
        });
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    async function api(endpoint, payload = {}, method = 'POST') {
        const res = await fetch(endpoint, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-Token': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: method === 'GET' ? undefined : JSON.stringify(payload),
        });
        const data = await res.json().catch(() => ({ ok: false, error: 'Invalid server response' }));
        if (!res.ok || data.ok === false) {
            throw new Error(data.error || 'Request failed');
        }
        return data;
    }

    function init() {
        initTheme();
        initSidebar();
        initGlobalSearch();
        if (window.lucide) {
            lucide.createIcons();
        }
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (window.bootstrap) new bootstrap.Tooltip(el);
        });
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        applyTheme,
        toggleTheme,
        toast,
        copyText,
        confirmAction,
        api,
        getCsrfToken,
    };
})();
