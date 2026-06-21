// SEMCTS - Smart Event Management & Contribution Tracking
window.SEMCTS = {
    currentView: 'splash',
    currentPage: 'dashboard',

    router: {
        go: function (view) {
            document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
            const el = document.getElementById('view-' + view);
            if (el) {
                el.classList.add('active');
                SEMCTS.currentView = view;
            }
        }
    },

    toggleMode: function () {
        const body = document.body;
        const currentMode = body.dataset.mode;
        body.dataset.mode = currentMode === 'dark' ? 'light' : 'dark';
    },

    togglePw: function (id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    },

    checkPwStrength: function (value, barsId = 'pwStrengthBars', labelId = 'pwStrengthLabel') {
        const bars = document.getElementById(barsId);
        const label = document.getElementById(labelId);
        let strength = 0;

        if (value.length >= 8) strength++;
        if (/[0-9]/.test(value)) strength++;
        if (/[^a-zA-Z0-9]/.test(value)) strength++;
        if (value.length >= 12) strength++;

        if (bars) {
            const segments = bars.querySelectorAll('.pw-strength-seg');
            segments.forEach((seg, i) => {
                seg.classList.toggle('active', i < strength);
            });
        }

        if (label) {
            const texts = ['Use 8+ characters with a number & symbol', 'Weak', 'Okay', 'Strong', 'Excellent'];
            label.textContent = texts[strength];
        }
    },

    selectChip: function (el) {
        const parent = el.parentElement;
        parent.querySelectorAll('.chip').forEach(c => c.classList.remove('is-selected'));
        el.classList.add('is-selected');
    },

    toast: function (title, msg, type = 'info') {
        alert(title + ': ' + msg);
    },

    handleLogin: async function (e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPw').value;
        const loginErrorEl = document.getElementById('loginError');
        loginErrorEl.style.display = 'none';

        try {
            const res = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ email, password })
            });

            if (res.ok) {
                const data = await res.json();
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                const err = await res.json();
                const message = err.errors?.email?.[0] || 'Login failed. Please check your credentials.';
                loginErrorEl.textContent = message;
                loginErrorEl.style.display = 'block';
            }
        } catch (err) {
            loginErrorEl.textContent = 'An error occurred: ' + err.message;
            loginErrorEl.style.display = 'block';
        }
    },

    handleRegister: async function (e) {
        e.preventDefault();
        const name = document.getElementById('regName').value;
        const email = document.getElementById('regEmail').value;
        const phone = document.getElementById('regPhone').value;
        const password = document.getElementById('regPw').value;
        const roleChip = document.querySelector('#view-register .chip.is-selected');
        const role = roleChip ? roleChip.dataset.role : 'organizer';
        const registerErrorEl = document.getElementById('registerError');
        if (registerErrorEl) {
            registerErrorEl.style.display = 'none';
        }

        try {
            const res = await fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ name, email, password, role, phone })
            });

            if (res.ok) {
                const data = await res.json();
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                const err = await res.json();
                const messages = Object.values(err.errors || {}).flat();
                const registerErrorEl = document.getElementById('registerError');
                if (registerErrorEl) {
                    registerErrorEl.textContent = messages.join(' ');
                    registerErrorEl.style.display = 'block';
                }
            }
        } catch (err) {
            const registerErrorEl = document.getElementById('registerError');
            if (registerErrorEl) {
                registerErrorEl.textContent = 'An error occurred: ' + err.message;
                registerErrorEl.style.display = 'block';
            }
        }
    },

    resetGoStep: function (step, e) {
        e.preventDefault();
        document.querySelectorAll('[id^="resetStepBar"]').forEach((bar, i) => {
            bar.classList.toggle('is-active', i < step);
        });
        for (let i = 1; i <= 3; i++) {
            const el = document.getElementById('resetStep' + i);
            if (el) el.style.display = i === step ? 'block' : 'none';
        }
    },

    handleResetComplete: function (e) {
        e.preventDefault();
        SEMCTS.router.go('login');
        SEMCTS.toast('Password Reset', 'Your password has been reset successfully!', 'success');
    },

    toggleSidebar: function () {
        const sidebar = document.getElementById('appSidebar');
        sidebar.classList.toggle('is-open');
    },

    toggleMobileSidebar: function () {
        const sidebar = document.getElementById('appSidebar');
        sidebar.classList.toggle('is-open');
    },

    toggleSubmenu: function (link) {
        const item = link.closest('.nav-item');
        const submenu = item.querySelector('.nav-submenu');
        if (submenu) {
            submenu.classList.toggle('is-open');
        }
    },

    go: function (page) {
        document.querySelectorAll('.page-section').forEach(sec => sec.classList.remove('active'));
        const el = document.getElementById('page-' + page);
        if (el) {
            el.classList.add('active');
            SEMCTS.currentPage = page;
        }
        const crumb = document.getElementById('breadcrumbCurrent');
        if (crumb) {
            const pageNames = {
                'dashboard': 'Dashboard',
                'events-all': 'All Events',
                'events-create': 'Create Event',
                'events-archived': 'Archived Events',
                'events-templates': 'Event Templates',
                'guests-all': 'Guest List',
                'guests-import': 'Import Guests',
                'guests-categories': 'Categories',
                'guests-rsvp': 'RSVP Tracker',
                'sms-compose': 'Compose & Send',
                'sms-templates': 'Templates',
                'sms-tracking': 'Delivery Tracking',
                'sms-schedule': 'Scheduled SMS',
                'wa-generator': 'Card Generator',
                'wa-templates': 'Card Templates',
                'wa-distribution': 'Distribution',
                'rsvp-dashboard': 'RSVP Confirmation',
                'contrib-classes': 'Contribution Classes',
                'contrib-planning': 'Planning',
                'contrib-tracking': 'Tracking',
                'contrib-installments': 'Installment Plans',
                'pay-links': 'Payment Links',
                'pay-methods': 'Methods & Providers',
                'pay-verification': 'Verification Log',
                'pay-receipts': 'Receipts',
                'followups': 'Follow-Up Reminders',
                'calendar': 'Calendar Sync',
                'report-financial': 'Financial Reports',
                'report-attendance': 'Attendance Reports',
                'report-event': 'Event Performance',
                'notifications': 'Notification Center',
                'users-all': 'All Users',
                'users-roles': 'Roles & Permissions',
                'settings': 'Settings'
            };
            crumb.textContent = pageNames[page] || page;
        }
        document.querySelectorAll('.nav-link, .nav-sublink').forEach(l => l.classList.remove('is-active'));
    },

    openDrawer: function (drawer) {
        SEMCTS.toast('Drawer', 'Drawer ' + drawer + ' coming soon!', 'info');
    }
};

// Initialize the app
document.addEventListener('DOMContentLoaded', function () {
    // Check current URL path to determine initial view
    const path = window.location.pathname;
    let initialView = 'splash';
    
    if (path === '/login' || path === '/auth') {
        initialView = 'login';
    } else if (path === '/register') {
        initialView = 'register';
    } else if (path.startsWith('/app')) {
        // If on /app, it should have been handled by auth middleware, but just in case
        // Show the app view (though this should only happen if logged in)
        initialView = 'app';
    }

    // If initial view isn't splash, show that immediately
    if (initialView !== 'splash') {
        SEMCTS.router.go(initialView);
    } else {
        // Auto-advance splash screen
        setTimeout(() => {
            const splash = document.getElementById('view-splash');
            if (splash && splash.classList.contains('active')) {
                SEMCTS.router.go('login');
            }
        }, 3000);
    }
});
