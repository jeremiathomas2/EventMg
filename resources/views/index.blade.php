<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SEMCTS — Smart Event Management &amp; Contribution Tracking</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-mode="dark">

<div id="app-root">

<!-- ============================================================
     SPLASH SCREEN
     ============================================================ -->
<section id="view-splash" class="view active">
  <div class="splash-inner">
    <div class="splash-ring-wrap">
      <svg viewBox="0 0 168 168">
        <defs>
          <linearGradient id="splashGoldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#E0C25E"/>
            <stop offset="100%" stop-color="#C9A227"/>
          </linearGradient>
        </defs>
        <circle class="splash-ring-track" cx="84" cy="84" r="75"/>
        <circle class="splash-ring-fill" cx="84" cy="84" r="75"/>
      </svg>
      <div class="splash-ring-center">
        <div class="splash-mark">SC</div>
        <div class="splash-mark-sub">Tracking</div>
      </div>
    </div>
    <div>
      <h1 class="splash-title">Smart <em>Event</em> &amp; Contribution</h1>
      <p class="splash-subtitle">Every gift accounted for, every guest expected. Preparing your celebration command center.</p>
    </div>
    <div>
      <div class="splash-progress"><div class="splash-progress-bar"></div></div>
      <p class="splash-status" id="splashStatus" style="margin-top:10px;">Loading guest registry…</p>
    </div>
  </div>
  <button class="splash-skip" onclick="SEMCTS.router.go('login')">Skip →</button>
</section>

<!-- ============================================================
     LOGIN PAGE
     ============================================================ -->
<section id="view-login" class="view">
  <div class="auth-view">
    <div class="auth-atmos">
      <div class="auth-atmos-content auth-brand">
        <div class="auth-brand-mark">SC</div>
        <div class="auth-brand-name">SEMCTS <span>Events</span></div>
      </div>
      <div class="auth-quote">
        <div class="auth-quote-mark">"</div>
        <p class="auth-quote-text">From the first invitation sent to the final contribution received — one calm dashboard for the whole celebration.</p>
        <p class="auth-quote-attrib">— Trusted by organizers across Dar es Salaam, Arusha &amp; Zanzibar</p>
      </div>
      <div class="auth-stats-row auth-atmos-content">
        <div><div class="auth-stat-num">12.4K+</div><div class="auth-stat-label">Guests Invited</div></div>
        <div><div class="auth-stat-num">98.2%</div><div class="auth-stat-label">Delivery Rate</div></div>
        <div><div class="auth-stat-num">TZS 480M</div><div class="auth-stat-label">Tracked</div></div>
      </div>
    </div>

    <div class="auth-panel-wrap">
      <div class="auth-card">
        <button class="auth-toggle-mode" onclick="SEMCTS.toggleMode()" title="Toggle light/dark" aria-label="Toggle theme">
          <svg id="authModeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        </button>
        <p class="auth-card-eyebrow">Welcome back</p>
        <h2 class="auth-card-title h-display">Sign in to your account</h2>
        <p class="auth-card-sub">Manage your events, guests, and contributions in one place.</p>

        <div id="loginError" style="display: none; color: var(--danger); margin-top: var(--space-4); font-size: 14px;"></div>

        <form onsubmit="return SEMCTS.handleLogin(event)">
          <div class="form-group">
            <label class="form-label">Email or phone number</label>
            <div class="form-input-wrap">
              <input class="form-input" id="loginEmail" type="text" placeholder="you@example.com" required>
              <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="form-input-wrap">
              <input class="form-input" type="password" id="loginPw" placeholder="••••••••" required>
              <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
              <button type="button" class="form-toggle-pw" onclick="SEMCTS.togglePw('loginPw',this)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
          <div class="form-meta-row">
            <label class="form-check"><input type="checkbox" checked> Remember me</label>
            <a class="link-gold" onclick="SEMCTS.router.go('reset')">Forgot password?</a>
          </div>
          <button type="submit" class="btn-ceremony">
            Sign In
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>

        <div class="auth-divider">or continue with</div>
        <div class="auth-social-row">
          <button class="btn-social" onclick="SEMCTS.toast('Google sign-in','Demo mode — connect a provider to enable.','info')">
            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 10.8v3.6h5a4.6 4.6 0 0 1-2 3l3.2 2.5c1.9-1.7 3-4.3 3-7.4 0-.7-.1-1.4-.2-2H12Z"/><path fill="#34A853" d="M5.3 14.3 4.5 15l-2 1.6C4 19.9 7.7 22 12 22c2.7 0 5-.9 6.7-2.4l-3.2-2.5c-.9.6-2 1-3.5 1-2.7 0-5-1.8-5.8-4.3Z"/><path fill="#4A90E2" d="M2.5 7.4A10 10 0 0 0 1.5 12c0 1.6.4 3.2 1 4.6l3.8-3a6 6 0 0 1 0-3.2Z"/><path fill="#FBBC05" d="M12 5.4c1.5 0 2.8.5 3.8 1.5l2.9-2.8C16.9 2.3 14.6 1.4 12 1.4 7.7 1.4 4 3.5 2.5 7.4l3.8 3c.8-2.5 3.1-5 5.7-5Z"/></svg>
            Google
          </button>
          <button class="btn-social" onclick="SEMCTS.toast('WhatsApp sign-in','Demo mode — connect a provider to enable.','info')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#25D366"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.4c1.5.8 3.1 1.2 4.8 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2Zm0 18.2c-1.5 0-3-.4-4.2-1.2l-.3-.2-3.1.8.8-3-.2-.3A8.2 8.2 0 1 1 12 20.2Z"/></svg>
            WhatsApp
          </button>
        </div>

        <p class="auth-footer-link">New to SEMCTS? <a class="link-gold" onclick="SEMCTS.router.go('register')">Create an account</a></p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     REGISTER PAGE
     ============================================================ -->
<section id="view-register" class="view">
  <div class="auth-view">
    <div class="auth-atmos">
      <div class="auth-atmos-content auth-brand">
        <div class="auth-brand-mark">SC</div>
        <div class="auth-brand-name">SEMCTS <span>Events</span></div>
      </div>
      <div class="auth-quote">
        <div class="auth-quote-mark">"</div>
        <p class="auth-quote-text">Set up your first event in minutes — guests, contribution classes, and payment links, all ready before the invitations go out.</p>
        <p class="auth-quote-attrib">— Onboarding takes under 5 minutes</p>
      </div>
      <div class="auth-stats-row auth-atmos-content">
        <div><div class="auth-stat-num">Free</div><div class="auth-stat-label">To get started</div></div>
        <div><div class="auth-stat-num">5 min</div><div class="auth-stat-label">Setup time</div></div>
        <div><div class="auth-stat-num">24/7</div><div class="auth-stat-label">Support</div></div>
      </div>
    </div>

    <div class="auth-panel-wrap">
      <div class="auth-card">
        <button class="auth-toggle-mode" onclick="SEMCTS.toggleMode()" title="Toggle light/dark" aria-label="Toggle theme">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        </button>
        <p class="auth-card-eyebrow">Get started</p>
        <h2 class="auth-card-title h-display">Create your account</h2>
        <p class="auth-card-sub">Start planning and tracking your event in minutes.</p>

        <div id="registerError" style="display: none; color: var(--danger); margin-top: var(--space-4); font-size: 14px;"></div>

        <form onsubmit="return SEMCTS.handleRegister(event)">
          <div class="form-row-split">
            <div class="form-group" style="margin-top:var(--space-5);">
              <label class="form-label">Full name</label>
              <div class="form-input-wrap">
                <input class="form-input" id="regName" type="text" placeholder="Amina Mwakasege" required>
                <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M5 21v-1a7 7 0 0 1 14 0v1"/></svg></span>
              </div>
            </div>
            <div class="form-group" style="margin-top:var(--space-5);">
              <label class="form-label">Phone number</label>
              <div class="form-input-wrap">
                <input class="form-input" id="regPhone" type="tel" placeholder="+255 7XX XXX XXX" required>
                <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg></span>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Email address</label>
            <div class="form-input-wrap">
              <input class="form-input" id="regEmail" type="email" placeholder="you@example.com" required>
              <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">I am registering as</label>
            <div class="chip-list">
              <div class="chip is-selected" data-role="organizer" onclick="SEMCTS.selectChip(this)">Event Organizer</div>
              <div class="chip" data-role="finance" onclick="SEMCTS.selectChip(this)">Finance Officer</div>
              <div class="chip" data-role="guest" onclick="SEMCTS.selectChip(this)">Guest / Contributor</div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="form-input-wrap">
              <input class="form-input" type="password" id="regPw" placeholder="Create a strong password" required oninput="SEMCTS.checkPwStrength(this.value)">
              <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
              <button type="button" class="form-toggle-pw" onclick="SEMCTS.togglePw('regPw',this)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="pw-strength" id="pwStrengthBars">
              <div class="pw-strength-seg"></div><div class="pw-strength-seg"></div><div class="pw-strength-seg"></div><div class="pw-strength-seg"></div>
            </div>
            <p class="pw-strength-label" id="pwStrengthLabel">Use 8+ characters with a number &amp; symbol</p>
          </div>
          <div class="form-meta-row" style="justify-content:flex-start;">
            <label class="form-check"><input type="checkbox" required> I agree to the <a class="link-gold" style="margin-left:4px;">Terms</a>&nbsp;&amp;&nbsp;<a class="link-gold">Privacy Policy</a></label>
          </div>
          <button type="submit" class="btn-ceremony">
            Create Account
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>

        <p class="auth-footer-link">Already have an account? <a class="link-gold" onclick="SEMCTS.router.go('login')">Sign in</a></p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     RESET PASSWORD — 3-step flow (Email → OTP → New Password)
     ============================================================ -->
<section id="view-reset" class="view">
  <div class="auth-view">
    <div class="auth-atmos">
      <div class="auth-atmos-content auth-brand">
        <div class="auth-brand-mark">SC</div>
        <div class="auth-brand-name">SEMCTS <span>Events</span></div>
      </div>
      <div class="auth-quote">
        <div class="auth-quote-mark">"</div>
        <p class="auth-quote-text">Locked out happens. Recovering access takes three short steps and you're back to tracking contributions.</p>
        <p class="auth-quote-attrib">— Account Recovery</p>
      </div>
      <div class="auth-stats-row auth-atmos-content">
        <div><div class="auth-stat-num">256-bit</div><div class="auth-stat-label">Encryption</div></div>
        <div><div class="auth-stat-num">&lt;2 min</div><div class="auth-stat-label">Recovery time</div></div>
        <div><div class="auth-stat-num">SSL</div><div class="auth-stat-label">Secured link</div></div>
      </div>
    </div>

    <div class="auth-panel-wrap">
      <div class="auth-card">
        <button class="auth-toggle-mode" onclick="SEMCTS.toggleMode()" title="Toggle light/dark" aria-label="Toggle theme">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        </button>

        <div class="reset-step-track">
          <div class="reset-step is-active" id="resetStepBar1"></div>
          <div class="reset-step" id="resetStepBar2"></div>
          <div class="reset-step" id="resetStepBar3"></div>
        </div>

        <!-- Step 1: Request -->
        <div id="resetStep1">
          <p class="auth-card-eyebrow">Step 1 of 3</p>
          <h2 class="auth-card-title h-display" style="font-size:24px;">Forgot your password?</h2>
          <p class="auth-card-sub">Enter the email linked to your account and we'll send a verification code.</p>
          <form onsubmit="return SEMCTS.resetGoStep(2,event)">
            <div class="form-group">
              <label class="form-label">Email address</label>
              <div class="form-input-wrap">
                <input class="form-input" type="email" placeholder="you@example.com" required>
                <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
              </div>
            </div>
            <button type="submit" class="btn-ceremony">
              Send Verification Code
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
          </form>
        </div>

        <!-- Step 2: OTP -->
        <div id="resetStep2" style="display:none;">
          <p class="auth-card-eyebrow">Step 2 of 3</p>
          <h2 class="auth-card-title h-display" style="font-size:24px;">Enter verification code</h2>
          <p class="auth-card-sub">We sent a 6-digit code to your email and phone via SMS.</p>
          <form onsubmit="return SEMCTS.resetGoStep(3,event)">
            <div class="otp-row">
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
              <input class="otp-box" maxlength="1" inputmode="numeric" required>
            </div>
            <p class="auth-footer-link" style="text-align:left;margin-top:var(--space-4);">Didn't receive it? <a class="link-gold">Resend code</a></p>
            <button type="submit" class="btn-ceremony">
              Verify Code
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
          </form>
        </div>

        <!-- Step 3: New Password -->
        <div id="resetStep3" style="display:none;">
          <p class="auth-card-eyebrow">Step 3 of 3</p>
          <h2 class="auth-card-title h-display" style="font-size:24px;">Set a new password</h2>
          <p class="auth-card-sub">Choose a strong password you haven't used before.</p>
          <form onsubmit="return SEMCTS.handleResetComplete(event)">
            <div class="form-group">
              <label class="form-label">New password</label>
              <div class="form-input-wrap">
                <input class="form-input" type="password" id="newPw1" placeholder="••••••••" required oninput="SEMCTS.checkPwStrength(this.value,'pwStrengthBars2','pwStrengthLabel2')">
                <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
              </div>
              <div class="pw-strength" id="pwStrengthBars2">
                <div class="pw-strength-seg"></div><div class="pw-strength-seg"></div><div class="pw-strength-seg"></div><div class="pw-strength-seg"></div>
              </div>
              <p class="pw-strength-label" id="pwStrengthLabel2">Use 8+ characters with a number &amp; symbol</p>
            </div>
            <div class="form-group">
              <label class="form-label">Confirm new password</label>
              <div class="form-input-wrap">
                <input class="form-input" type="password" id="newPw2" placeholder="••••••••" required>
                <span class="form-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
              </div>
            </div>
            <button type="submit" class="btn-ceremony">
              Reset Password
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
            </button>
          </form>
        </div>

        <a class="auth-back" onclick="SEMCTS.router.go('login')" style="margin-top:var(--space-6);justify-content:center;display:flex;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
          Back to sign in
        </a>
      </div>
    </div>
  </div>
</section>

</div><!-- /app-root -->

<!-- ============================================================
     MAIN APPLICATION SHELL
     ============================================================ -->
<section id="view-app" class="view">
<div class="sidebar-scrim" onclick="SEMCTS.toggleMobileSidebar()"></div>
<div class="app-shell" id="appShell">


  <!-- ---------- SIDEBAR ---------- -->
  <aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-mark">SC</div>
      <div class="sidebar-brand-text">SEMCTS</div>
    </div>

    <div class="sidebar-search">
      <div class="sidebar-search-inner">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" placeholder="Quick find…">
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-group-label">Overview</div>
      <div class="nav-item is-active">
        <a class="nav-link" onclick="SEMCTS.go('dashboard')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
          <span class="nav-link-label">Dashboard</span>
        </a>
      </div>

      <div class="sidebar-group-label">Event &amp; Guests</div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          <span class="nav-link-label">Event Management</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink is-active" onclick="SEMCTS.go('events-all')">All Events</a>
          <a class="nav-sublink" onclick="SEMCTS.go('events-create')">Create Event</a>
          <a class="nav-sublink" onclick="SEMCTS.go('events-archived')">Archived Events</a>
          <a class="nav-sublink" onclick="SEMCTS.go('events-templates')">Event Templates</a>
        </div>
      </div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="nav-link-label">Guest Management</span>
          <span class="nav-badge">312</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('guests-all')">Guest List</a>
          <a class="nav-sublink" onclick="SEMCTS.go('guests-import')">Import Guests</a>
          <a class="nav-sublink" onclick="SEMCTS.go('guests-categories')">Categories</a>
          <a class="nav-sublink" onclick="SEMCTS.go('guests-rsvp')">RSVP Tracker</a>
        </div>
      </div>

      <div class="sidebar-group-label">Invitations</div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
          <span class="nav-link-label">SMS Invitations</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('sms-compose')">Compose &amp; Send</a>
          <a class="nav-sublink" onclick="SEMCTS.go('sms-templates')">Templates</a>
          <a class="nav-sublink" onclick="SEMCTS.go('sms-tracking')">Delivery Tracking</a>
          <a class="nav-sublink" onclick="SEMCTS.go('sms-schedule')">Scheduled SMS</a>
        </div>
      </div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          <span class="nav-link-label">WhatsApp Cards</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('wa-generator')">Card Generator</a>
          <a class="nav-sublink" onclick="SEMCTS.go('wa-templates')">Card Templates</a>
          <a class="nav-sublink" onclick="SEMCTS.go('wa-distribution')">Distribution</a>
        </div>
      </div>

      <div class="nav-item">
        <a class="nav-link" onclick="SEMCTS.go('rsvp-dashboard')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          <span class="nav-link-label">RSVP Confirmation</span>
        </a>
      </div>

      <div class="sidebar-group-label">Contributions</div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 9.5c0-1.4 1.3-2.5 3-2.5s3 1.1 3 2.5-1.3 2-3 2.5-3 1.1-3 2.5 1.3 2.5 3 2.5 3-1.1 3-2.5"/></svg>
          <span class="nav-link-label">Contribution Mgmt</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('contrib-classes')">Contribution Classes</a>
          <a class="nav-sublink" onclick="SEMCTS.go('contrib-planning')">Planning</a>
          <a class="nav-sublink" onclick="SEMCTS.go('contrib-tracking')">Tracking</a>
          <a class="nav-sublink" onclick="SEMCTS.go('contrib-installments')">Installment Plans</a>
        </div>
      </div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
          <span class="nav-link-label">Payment Gateway</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('pay-links')">Payment Links</a>
          <a class="nav-sublink" onclick="SEMCTS.go('pay-methods')">Methods &amp; Providers</a>
          <a class="nav-sublink" onclick="SEMCTS.go('pay-verification')">Verification Log</a>
          <a class="nav-sublink" onclick="SEMCTS.go('pay-receipts')">Receipts</a>
        </div>
      </div>

      <div class="nav-item">
        <a class="nav-link" onclick="SEMCTS.go('followups')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="nav-link-label">Follow-Up Reminders</span>
          <span class="nav-badge">7</span>
        </a>
      </div>

      <div class="sidebar-group-label">Schedule &amp; Reports</div>

      <div class="nav-item">
        <a class="nav-link" onclick="SEMCTS.go('calendar')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><circle cx="8" cy="14" r="1"/><circle cx="12" cy="14" r="1"/><circle cx="16" cy="14" r="1"/></svg>
          <span class="nav-link-label">Calendar Sync</span>
        </a>
      </div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
          <span class="nav-link-label">Reports &amp; Analytics</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('report-financial')">Financial Reports</a>
          <a class="nav-sublink" onclick="SEMCTS.go('report-attendance')">Attendance Reports</a>
          <a class="nav-sublink" onclick="SEMCTS.go('report-event')">Event Performance</a>
        </div>
      </div>

      <div class="nav-item">
        <a class="nav-link" onclick="SEMCTS.go('notifications')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
          <span class="nav-link-label">Notification Center</span>
        </a>
      </div>

      <div class="sidebar-group-label">Administration</div>

      <div class="nav-item" data-submenu>
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
          <span class="nav-link-label">User Management</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink" onclick="SEMCTS.go('users-all')">All Users</a>
          <a class="nav-sublink" onclick="SEMCTS.go('users-roles')">Roles &amp; Permissions</a>
        </div>
      </div>

      <div class="nav-item">
        <a class="nav-link" onclick="SEMCTS.go('settings')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          <span class="nav-link-label">Settings</span>
        </a>
      </div>
    </nav>

    <div class="sidebar-footer-card">
      <div class="sidebar-footer-card-title">Wedding of Mary &amp; Peter</div>
      <div class="sidebar-footer-card-text">62% of contribution target reached · 18 days to go</div>
      <button onclick="SEMCTS.go('dashboard')">View Event</button>
    </div>
  </aside>

  <!-- ---------- HEADER ---------- -->
  <header class="app-header">
    <div class="header-left">
      <button class="header-burger" onclick="SEMCTS.toggleSidebar()" id="burgerBtn" aria-label="Toggle sidebar">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
      <div class="breadcrumb">
        <span class="breadcrumb-item">SEMCTS</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-item is-current" id="breadcrumbCurrent">Dashboard</span>
      </div>
    </div>

    <div class="header-search">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="text" placeholder="Search guests, events, payments…">
      <kbd>⌘K</kbd>
    </div>

    <div class="header-right">
      <button class="header-icon-btn" onclick="SEMCTS.toggleMode()" title="Toggle light/dark mode">
        <svg id="appModeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
      </button>
      <button class="header-icon-btn" onclick="SEMCTS.openDrawer('themeDrawer')" title="Customize theme">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.5-.76 1.5-1.5 0-.39-.15-.74-.4-1-.25-.27-.4-.62-.4-1 0-.83.67-1.5 1.5-1.5H16c3.31 0 6-2.69 6-6 0-4.96-4.49-9-10-9Z"/></svg>
      </button>
      <button class="header-icon-btn" onclick="SEMCTS.toast('Notifications','3 payment confirmations awaiting review.','info')" title="Notifications">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="dot"></span>
      </button>
      <div class="header-divider"></div>
      <div class="header-profile" onclick="SEMCTS.toast('Profile menu','Demo mode — full profile menu coming soon.','info')">
        <div class="avatar">AM</div>
        <div>
          <div class="header-profile-name">Amina M.</div>
          <div class="header-profile-role">Event Organizer</div>
        </div>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
      </div>
    </div>
  </header>

  <!-- ---------- MAIN CANVAS ---------- -->
  <main class="app-main" id="appMain">

    <!-- ================= DASHBOARD ================= -->
    <div class="page-section active" id="page-dashboard">
      <div class="page-head">
        <div>
          <h1 class="page-title h-display">Good afternoon, Amina 👋</h1>
          <p class="page-sub">Here's how the Wedding of Mary &amp; Peter is tracking today, 20 Dec 2026.</p>
        </div>
        <div style="display:flex;gap:10px;">
          <button class="btn btn-outline" onclick="SEMCTS.go('report-financial')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
            View Reports
          </button>
          <button class="btn btn-primary" onclick="SEMCTS.go('events-create')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
            New Event
          </button>
        </div>
      </div>

      <div class="stat-grid">
        <div class="card card-hover-lift stat-card">
          <div class="stat-card-top">
            <div class="stat-icon" style="background:rgba(201,162,39,0.14);color:var(--gold);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span class="stat-trend up"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m18 9-6-6-6 6M12 3v18"/></svg>12%</span>
          </div>
          <div class="stat-value">312</div>
          <div class="stat-label">Guests Invited</div>
        </div>
        <div class="card card-hover-lift stat-card">
          <div class="stat-card-top">
            <div class="stat-icon" style="background:rgba(79,138,106,0.14);color:var(--success);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <span class="stat-trend up"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m18 9-6-6-6 6M12 3v18"/></svg>8%</span>
          </div>
          <div class="stat-value">247</div>
          <div class="stat-label">Confirmed Attendance</div>
        </div>
        <div class="card card-hover-lift stat-card">
          <div class="stat-card-top">
            <div class="stat-icon" style="background:rgba(62,124,140,0.14);color:var(--info);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
            </div>
            <span class="stat-trend up"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m18 9-6-6-6 6M12 3v18"/></svg>23%</span>
          </div>
          <div class="stat-value">TZS 298M</div>
          <div class="stat-label">Total Contributions</div>
        </div>
        <div class="card card-hover-lift stat-card">
          <div class="stat-card-top">
            <div class="stat-icon" style="background:rgba(194,97,63,0.14);color:var(--terracotta);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
            </div>
            <span class="stat-trend down"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m6 15 6 6 6-6M12 21V3"/></svg>5%</span>
          </div>
          <div class="stat-value">TZS 182M</div>
          <div class="stat-label">Outstanding Balance</div>
        </div>
      </div>

      <!-- Continued in next section: contribution ring + activity feed + tables -->

      <div class="section-grid">
        <div class="card card-hover-lift">
          <div class="card-head">
            <div class="card-title h-display">Contribution Activity</div>
            <a class="card-action" onclick="SEMCTS.go('contrib-tracking')">View all →</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Contributor</th><th>Class</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
              <tbody>
                <tr>
                  <td><div class="row-person"><div class="avatar-sm">JK</div><div><div class="row-person-name">John Kessy</div><div class="row-person-sub">+255 754 221 098</div></div></div></td>
                  <td><span class="badge badge-gold">Gold</span></td>
                  <td>TZS 250,000</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>Today, 2:14 PM</td>
                </tr>
                <tr>
                  <td><div class="row-person"><div class="avatar-sm">FN</div><div><div class="row-person-name">Fatma Nassoro</div><div class="row-person-sub">+255 712 884 410</div></div></div></td>
                  <td><span class="badge badge-info">Silver</span></td>
                  <td>TZS 60,000 <span style="color:var(--text-muted);">/ 100,000</span></td>
                  <td><span class="badge badge-warn">Partial</span></td>
                  <td>Today, 11:02 AM</td>
                </tr>
                <tr>
                  <td><div class="row-person"><div class="avatar-sm">RM</div><div><div class="row-person-name">Raphael Mushi</div><div class="row-person-sub">+255 689 220 771</div></div></div></td>
                  <td><span class="badge badge-gold">Platinum</span></td>
                  <td>TZS 500,000</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>Yesterday</td>
                </tr>
                <tr>
                  <td><div class="row-person"><div class="avatar-sm">ES</div><div><div class="row-person-name">Esther Shayo</div><div class="row-person-sub">+255 765 003 552</div></div></div></td>
                  <td>Bronze</td>
                  <td>TZS 0 <span style="color:var(--text-muted);">/ 50,000</span></td>
                  <td><span class="badge badge-danger">Overdue</span></td>
                  <td>3 days ago</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card card-hover-lift">
          <div class="card-head">
            <div class="card-title h-display">Goal Progress</div>
          </div>
          <div class="ring-wrap">
            <svg viewBox="0 0 160 160">
              <circle class="ring-track" cx="80" cy="80" r="68"/>
              <circle class="ring-fill" cx="80" cy="80" r="68" stroke-dasharray="427" stroke-dashoffset="427" id="dashRing"/>
            </svg>
            <div class="ring-center">
              <div class="ring-pct">62%</div>
              <div class="ring-pct-label">of target</div>
            </div>
          </div>
          <div style="margin-top:var(--space-5);display:flex;flex-direction:column;gap:14px;">
            <div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Raised</span><span style="font-weight:700;">TZS 298M</span></div>
              <div class="progress-bar"><div class="progress-bar-fill" style="width:62%;"></div></div>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:12.5px;padding-top:10px;border-top:1px solid var(--border-subtle);">
              <span style="color:var(--text-secondary);">Target amount</span><span style="font-weight:700;">TZS 480M</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:12.5px;">
              <span style="color:var(--text-secondary);">Days remaining</span><span style="font-weight:700;color:var(--terracotta);">18 days</span>
            </div>
          </div>
        </div>
      </div>

      <div class="section-grid" style="grid-template-columns:1fr 1fr;">
        <div class="card card-hover-lift">
          <div class="card-head">
            <div class="card-title h-display">RSVP Breakdown</div>
            <a class="card-action" onclick="SEMCTS.go('rsvp-dashboard')">Details →</a>
          </div>
          <div style="display:flex;flex-direction:column;gap:14px;">
            <div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Confirmed</span><span style="font-weight:700;color:var(--success);">247</span></div>
              <div class="progress-bar"><div class="progress-bar-fill" style="width:79%;background:linear-gradient(90deg,var(--success),#6FAE8A);"></div></div>
            </div>
            <div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Pending</span><span style="font-weight:700;color:var(--warn);">48</span></div>
              <div class="progress-bar"><div class="progress-bar-fill" style="width:15%;background:linear-gradient(90deg,var(--warn),#E0B14A);"></div></div>
            </div>
            <div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Declined</span><span style="font-weight:700;color:var(--danger);">17</span></div>
              <div class="progress-bar"><div class="progress-bar-fill" style="width:6%;background:linear-gradient(90deg,var(--danger),#D17C6D);"></div></div>
            </div>
          </div>
        </div>

        <div class="card card-hover-lift">
          <div class="card-head">
            <div class="card-title h-display">Upcoming Reminders</div>
            <a class="card-action" onclick="SEMCTS.go('followups')">Manage →</a>
          </div>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:34px;height:34px;border-radius:50%;background:rgba(201,162,39,0.14);color:var(--gold);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg></div>
              <div><div style="font-size:13px;font-weight:600;">Balance reminder — 7 contributors</div><div style="font-size:11.5px;color:var(--text-muted);">SMS scheduled for tomorrow, 9:00 AM</div></div>
            </div>
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:34px;height:34px;border-radius:50%;background:rgba(62,124,140,0.14);color:var(--info);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div>
              <div><div style="font-size:13px;font-weight:600;">Google Calendar sync — 7 days before</div><div style="font-size:11.5px;color:var(--text-muted);">Auto-reminder to 247 confirmed guests</div></div>
            </div>
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:34px;height:34px;border-radius:50%;background:rgba(177,75,60,0.14);color:var(--danger);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg></div>
              <div><div style="font-size:13px;font-weight:600;">3 overdue contributions</div><div style="font-size:11.5px;color:var(--text-muted);">Follow-up SMS &amp; WhatsApp pending review</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= GENERIC PLACEHOLDER PAGE (for nav items not yet built out) ================= -->
    <div class="page-section" id="page-generic">
      <div class="page-head">
        <div>
          <h1 class="page-title h-display" id="genericTitle">Module</h1>
          <p class="page-sub" id="genericSub">This section is part of the SEMCTS module map.</p>
        </div>
      </div>
      <div class="card empty-state">
        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
        <div class="empty-state-title">Build this module next</div>
        <p style="max-width:380px;margin:0 auto 18px;font-size:13px;">This area is wired into navigation and ready for its dedicated UI — tables, forms, and workflows specific to this module.</p>
        <button class="btn btn-primary" onclick="SEMCTS.go('dashboard')">Back to Dashboard</button>
      </div>
    </div>

  </main>

  <!-- ---------- FOOTER ---------- -->
  <footer class="app-footer">
    <div class="footer-status">
      <span class="pulse-dot"></span>
      All systems operational
    </div>
    <div class="footer-links">
      <a onclick="SEMCTS.toast('Help Center','Demo mode — documentation coming soon.','info')">Help</a>
      <a onclick="SEMCTS.toast('Privacy Policy','Demo mode.','info')">Privacy</a>
      <a onclick="SEMCTS.toast('Terms of Service','Demo mode.','info')">Terms</a>
    </div>
    <div>© 2026 SEMCTS — v2.4.0</div>
  </footer>

</div>
</section>

<!-- ============================================================
     THEME CUSTOMIZER DRAWER
     ============================================================ -->
<div class="modal-scrim" id="themeDrawerScrim" onclick="if(event.target===this)SEMCTS.closeDrawer('themeDrawer')">
  <aside class="drawer">
    <div class="drawer-head">
      <h3 class="drawer-title h-display">Customize Theme</h3>
      <button class="drawer-close" onclick="SEMCTS.closeDrawer('themeDrawer')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <p class="drawer-sub">Changes apply instantly across the whole workspace.</p>

    <div class="tc-section">
      <div class="tc-label">Appearance Mode</div>
      <div class="tc-mode-row">
        <button class="tc-mode-btn is-active" id="tcModeDark" onclick="SEMCTS.setMode('dark')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
          Dark
        </button>
        <button class="tc-mode-btn" id="tcModeLight" onclick="SEMCTS.setMode('light')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          Light
        </button>
      </div>
    </div>

    <div class="tc-section">
      <div class="tc-label">Color Presets</div>
      <div class="tc-preset-grid">
        <div class="tc-preset is-selected" onclick="SEMCTS.applyPreset('teal',this)" title="Teal &amp; Gold (default)">
          <span style="background:#0F2A2E;"></span><span style="background:#15363B;"></span><span style="background:#C9A227;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('plum',this)" title="Plum &amp; Rose">
          <span style="background:#2E1433;"></span><span style="background:#3D1C44;"></span><span style="background:#C2613F;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('navy',this)" title="Midnight &amp; Sapphire">
          <span style="background:#0B1B33;"></span><span style="background:#122446;"></span><span style="background:#4C8DFF;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('forest',this)" title="Forest &amp; Amber">
          <span style="background:#102016;"></span><span style="background:#16301F;"></span><span style="background:#D9A441;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('charcoal',this)" title="Charcoal &amp; Coral">
          <span style="background:#1C1C1C;"></span><span style="background:#262626;"></span><span style="background:#E0654F;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('wine',this)" title="Wine &amp; Blush">
          <span style="background:#2B0F18;"></span><span style="background:#3A1622;"></span><span style="background:#E08FA0;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('ocean',this)" title="Ocean &amp; Mint">
          <span style="background:#072A30;"></span><span style="background:#0C3A42;"></span><span style="background:#4FD1B5;"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('graphite',this)" title="Graphite &amp; Gold">
          <span style="background:#23272B;"></span><span style="background:#2E3338;"></span><span style="background:#C9A227;"></span>
        </div>
      </div>
    </div>

    <div class="tc-section">
      <div class="tc-label">Header</div>
      <div class="tc-color-row">
        <span class="tc-color-name">Background</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexHeaderBg">#0F2A2E</span>
          <div class="tc-swatch" style="background:#0F2A2E;"><input type="color" value="#0F2A2E" oninput="SEMCTS.setVar('--header-bg',this.value,'hexHeaderBg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <span class="tc-color-name">Text</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexHeaderFg">#FAF7F0</span>
          <div class="tc-swatch" style="background:#FAF7F0;"><input type="color" value="#FAF7F0" oninput="SEMCTS.setVar('--header-fg',this.value,'hexHeaderFg')"></div>
        </div>
      </div>
    </div>

    <div class="tc-section">
      <div class="tc-label">Sidebar</div>
      <div class="tc-color-row">
        <span class="tc-color-name">Background</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexSidebarBg">#15363B</span>
          <div class="tc-swatch" style="background:#15363B;"><input type="color" value="#15363B" oninput="SEMCTS.setVar('--sidebar-bg',this.value,'hexSidebarBg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <span class="tc-color-name">Text</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexSidebarFg">#CFE0DC</span>
          <div class="tc-swatch" style="background:#CFE0DC;"><input type="color" value="#CFE0DC" oninput="SEMCTS.setVar('--sidebar-fg',this.value,'hexSidebarFg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <span class="tc-color-name">Active item</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexSidebarActive">#C9A227</span>
          <div class="tc-swatch" style="background:#C9A227;"><input type="color" value="#C9A227" oninput="SEMCTS.setVar('--sidebar-active',this.value,'hexSidebarActive')"></div>
        </div>
      </div>
    </div>

    <div class="tc-section">
      <div class="tc-label">Footer</div>
      <div class="tc-color-row">
        <span class="tc-color-name">Background</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexFooterBg">#0F2A2E</span>
          <div class="tc-swatch" style="background:#0F2A2E;"><input type="color" value="#0F2A2E" oninput="SEMCTS.setVar('--footer-bg',this.value,'hexFooterBg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <span class="tc-color-name">Text</span>
        <div class="tc-color-input-wrap">
          <span class="tc-hex" id="hexFooterFg">#9FB7B2</span>
          <div class="tc-swatch" style="background:#9FB7B2;"><input type="color" value="#9FB7B2" oninput="SEMCTS.setVar('--footer-fg',this.value,'hexFooterFg')"></div>
        </div>
      </div>
    </div>

    <button class="tc-reset-btn" onclick="SEMCTS.resetTheme()">Reset to default theme</button>
  </aside>
</div>

<!-- Toast container -->
<div class="toast-stack" id="toastStack"></div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
