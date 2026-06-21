@extends('layouts.app')

@section('content')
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

        <form onsubmit="return SEMCTS.handleLogin(event)">
          <div class="form-group">
            <label class="form-label">Email or phone number</label>
            <div class="form-input-wrap">
              <input class="form-input" type="text" placeholder="you@example.com" required>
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


@endsection