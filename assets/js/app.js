/* ═══════════════════════════════════════════════════════════════
   APP.JS — Global JS: AOS, GSAP, Notification Polling, Theme
═══════════════════════════════════════════════════════════════ */

// ─── AOS (Animate on Scroll) Init ───────────────────────────
AOS.init({ once: true, duration: 600, offset: 60 });

// ─── Sidebar Toggle (GSAP) ──────────────────────────────────
const sidebarToggleBtn = document.getElementById('sidebar-toggle');
const sidebar          = document.getElementById('sidebar');
const mainContent      = document.getElementById('main-content');

if (sidebarToggleBtn && sidebar) {
    // Load saved state
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed) sidebar.classList.add('collapsed');

    sidebarToggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });
}

// ─── Theme Toggle ───────────────────────────────────────────
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon      = document.getElementById('theme-icon');
const htmlEl         = document.documentElement;

const savedTheme = localStorage.getItem('theme') || 'dark';
htmlEl.setAttribute('data-bs-theme', savedTheme);
updateThemeIcon(savedTheme);

themeToggleBtn && themeToggleBtn.addEventListener('click', () => {
    const next = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    htmlEl.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
    updateThemeIcon(next);
});

function updateThemeIcon(theme) {
    if (!themeIcon) return;
    themeIcon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
}

// ─── DataTable Default Init ─────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.data-table').forEach(table => {
        $(table).DataTable({
            responsive: true,
            pageLength: 15,
            dom: "<'row mb-2'<'col-sm-6'l><'col-sm-6'f>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row mt-2'<'col-sm-5'i><'col-sm-7'p>>",
            language: {
                search: '',
                searchPlaceholder: 'Search...',
                lengthMenu: 'Show _MENU_',
            }
        });
    });

    // Select2 Init
    $('[data-select2]').select2({ theme: 'default', width: '100%' });

    // Flatpickr Init
    document.querySelectorAll('[data-flatpickr]').forEach(el => {
        flatpickr(el, {
            dateFormat: 'Y-m-d',
            allowInput: true,
            dayjs: true,
        });
    });

    // Auto-dismiss flash alerts after 5s
    document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
        const ms = parseInt(el.dataset.autoDismiss || 5000);
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert && bsAlert.close();
        }, ms);
    });

    // SweetAlert confirm-delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const href    = this.href || '#';
            const form    = this.closest('form');
            const message = this.dataset.confirm || 'Are you sure?';
            Swal.fire({
                title: 'Confirm',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Yes, proceed!',
                background: '#1E293B',
                color: '#F1F5F9',
            }).then(result => {
                if (result.isConfirmed) {
                    if (form) form.submit();
                    else if (href !== '#') window.location.href = href;
                }
            });
        });
    });

    // Number counter animation for KPI cards
    document.querySelectorAll('.kpi-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        let current  = 0;
        const step   = Math.ceil(target / 60);
        const timer  = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString();
            if (current >= target) clearInterval(timer);
        }, 16);
    });
});

// ─── Notification Bell Polling (every 8s) ──────────────────
function pollNotifications() {
    const badge = document.getElementById('notif-badge');
    if (!badge) return;

    const userRole = badge.dataset.role || 'student';

    fetch('/placement/api/notifications/unread_count', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.ok ? r.json() : null)
    .then(data => {
        if (!data) return;
        const count = parseInt(data.count) || 0;
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = '';
            badge.classList.add('pulse-animation');
        } else {
            badge.style.display = 'none';
            badge.classList.remove('pulse-animation');
        }
    })
    .catch(() => {});
}

// Start polling after DOM loaded
document.addEventListener('DOMContentLoaded', () => {
    pollNotifications();
    setInterval(pollNotifications, 8000);
});

// ─── GSAP Micro-animations ──────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Animate KPI cards in on load
    if (window.gsap && document.querySelectorAll('.kpi-card').length) {
        gsap.from('.kpi-card', {
            y: 30, opacity: 0, duration: 0.5,
            stagger: 0.1, ease: 'power3.out'
        });
    }
});

// ─── Progress Ring (SVG) ────────────────────────────────────
function drawProgressRing(canvasId, value, max, color) {
    const el = document.getElementById(canvasId);
    if (!el) return;
    const pct = Math.min((value / max) * 283, 283);
    el.style.stroke = color;
    el.style.strokeDashoffset = 283 - pct;
}
