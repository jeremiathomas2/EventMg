
/* ============================================================
   SEMCTS APPLICATION LOGIC
   ============================================================ */
const SEMCTS = {

  state:{
    mode: localStorage.getItem('semcts_mode') || 'dark',
    sidebarCollapsed:false,
    mobileSidebarOpen:false,
    currentView:'splash',
    selectedRole:'organizer',
    defaultTheme:{
      headerBg:'#0F2A2E', headerFg:'#FAF7F0',
      sidebarBg:'#15363B', sidebarFg:'#CFE0DC', sidebarActive:'#C9A227',
      footerBg:'#0F2A2E', footerFg:'#9FB7B2'
    },
    currentTheme: JSON.parse(localStorage.getItem('semcts_theme')) || null
  },

  presets:{
    teal:    { headerBg:'#0F2A2E', headerFg:'#FAF7F0', sidebarBg:'#15363B', sidebarFg:'#CFE0DC', sidebarActive:'#C9A227', footerBg:'#0F2A2E', footerFg:'#9FB7B2' },
    plum:    { headerBg:'#2E1433', headerFg:'#F6EEF7', sidebarBg:'#3D1C44', sidebarFg:'#E0CCE3', sidebarActive:'#C2613F', footerBg:'#2E1433', footerFg:'#B79DBB' },
    navy:    { headerBg:'#0B1B33', headerFg:'#EAF1FF', sidebarBg:'#122446', sidebarFg:'#C7D6F0', sidebarActive:'#4C8DFF', footerBg:'#0B1B33', footerFg:'#8FA3C9' },
    forest:  { headerBg:'#102016', headerFg:'#EFF6F1', sidebarBg:'#16301F', sidebarFg:'#CBE0D2', sidebarActive:'#D9A441', footerBg:'#102016', footerFg:'#92AB9B' },
    charcoal:{ headerBg:'#1C1C1C', headerFg:'#F5F5F5', sidebarBg:'#262626', sidebarFg:'#D6D6D6', sidebarActive:'#E0654F', footerBg:'#1C1C1C', footerFg:'#9A9A9A' },
    wine:    { headerBg:'#2B0F18', headerFg:'#FBEFF2', sidebarBg:'#3A1622', sidebarFg:'#E6CCD4', sidebarActive:'#E08FA0', footerBg:'#2B0F18', footerFg:'#B08F97' },
    ocean:   { headerBg:'#072A30', headerFg:'#EAFBF8', sidebarBg:'#0C3A42', sidebarFg:'#C5E6E1', sidebarActive:'#4FD1B5', footerBg:'#072A30', footerFg:'#86ACA7' },
    graphite:{ headerBg:'#23272B', headerFg:'#F2F2F2', sidebarBg:'#2E3338', sidebarFg:'#D2D6D9', sidebarActive:'#C9A227', footerBg:'#23272B', footerFg:'#9AA0A5' }
  },

  /* ---------------- View Router ---------------- */
  router:{
    go(name){
      // Check if we have the view elements on this page
      const hasViews = document.querySelectorAll('.view').length > 0;
      
      if(name === 'app') {
        // Always redirect to the actual app dashboard
        window.location.href = '/app/dashboard';
        return;
      }

      if(hasViews) {
        // We're on the index page with all views, just switch active class
        document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
        const target = document.getElementById('view-'+name);
        if(target) target.classList.add('active');
        SEMCTS.state.currentView = name;
        window.scrollTo(0,0);
        if(name === 'reset'){ SEMCTS.resetFlowReset(); }
      } else {
        // We're on another page, redirect to auth to get the full set of views
        window.location.href = '/auth';
      }
    }
  },
  go(view){
    const topLevelViews = ['splash','login','register','reset','app'];
    if(topLevelViews.includes(view)){
      SEMCTS.router.go(view);
    } else {
      const info = SEMCTS.navLabels[view];
      SEMCTS.navigate(view, info ? info[0] : view, info ? info[1] : '');
    }
  },

  /* ---------------- App navigation (sidebar -> page sections) ---------------- */
  navigate(routeId, label, sublabel){
    // Map route IDs to Laravel routes!
    const routeMap = {
      'dashboard': '/app/dashboard',
      'events-all': '/app/events/all',
      'events-create': '/app/events/create',
      'events-archived': '/app/events/archived',
      'events-templates': '/app/events/templates',
      'guests-all': '/app/guests/all',
      'guests-import': '/app/guests/import',
      'guests-categories': '/app/guests/categories',
      'guests-rsvp': '/app/guests/rsvp',
      'sms-compose': '/app/sms/compose',
      'sms-templates': '/app/sms/templates',
      'sms-tracking': '/app/sms/tracking',
      'sms-schedule': '/app/sms/schedule',
      'wa-generator': '/app/whatsapp/generator',
      'wa-templates': '/app/whatsapp/templates',
      'wa-distribution': '/app/whatsapp/distribution',
      'rsvp-dashboard': '/app/rsvp',
      'contrib-classes': '/app/contributions/classes',
      'contrib-planning': '/app/contributions/planning',
      'contrib-tracking': '/app/contributions/tracking',
      'contrib-installments': '/app/contributions/installments',
      'pay-links': '/app/payments/links',
      'pay-methods': '/app/payments/methods',
      'pay-verification': '/app/payments/verification',
      'pay-receipts': '/app/payments/receipts',
      'followups': '/app/followups',
      'calendar': '/app/calendar',
      'report-financial': '/app/reports/financial',
      'report-attendance': '/app/reports/attendance',
      'report-event': '/app/reports/event',
      'notifications': '/app/notifications',
      'users-all': '/app/users/all',
      'users-roles': '/app/users/roles',
      'settings': '/app/settings'
    };
    if(routeMap[routeId]) {
      window.location.href = routeMap[routeId];
    }
  },

  // Maps every nav onclick id to a human label/sublabel, then calls navigate()
  navLabels:{
    'dashboard':['Dashboard',''],
    'events-all':['All Events','Every event you organize or co-manage, in one list.'],
    'events-create':['Create Event','Set up event details, contribution requirements, and guest expectations.'],
    'events-archived':['Archived Events','Past events kept for reporting and reference.'],
    'events-templates':['Event Templates','Reusable event setups for weddings, graduations & more.'],
    'guests-all':['Guest List','Every invited guest, their category, and contribution class.'],
    'guests-import':['Import Guests','Bring guests in from Excel, CSV, or Google Contacts.'],
    'guests-categories':['Guest Categories','Organize guests into family, sponsors, VIPs and more.'],
    'guests-rsvp':['RSVP Tracker','Live attendance confirmations as they arrive.'],
    'sms-compose':['Compose & Send SMS','Write and send invitations to individuals or groups.'],
    'sms-templates':['SMS Templates','Reusable message templates for invitations and reminders.'],
    'sms-tracking':['SMS Delivery Tracking','Sent, delivered, pending and failed message status.'],
    'sms-schedule':['Scheduled SMS','Messages queued for future delivery.'],
    'wa-generator':['WhatsApp Card Generator','Build customized invitation cards with QR codes.'],
    'wa-templates':['Card Templates','Wedding, graduation, birthday & corporate card designs.'],
    'wa-distribution':['WhatsApp Distribution','Send invitation cards individually or in bulk.'],
    'rsvp-dashboard':['RSVP Confirmation','Accepted, declined and tentative responses at a glance.'],
    'contrib-classes':['Contribution Classes','Bronze, Silver, Gold & Platinum giving tiers.'],
    'contrib-planning':['Contribution Planning','Assign guests to classes and set targets & deadlines.'],
    'contrib-tracking':['Contribution Tracking','Expected vs. paid amounts and full payment history.'],
    'contrib-installments':['Installment Plans','Split contributions into scheduled payments.'],
    'pay-links':['Payment Links','Generate secure, class-specific payment links.'],
    'pay-methods':['Payment Methods','M-Pesa, Tigo Pesa, HaloPesa, Airtel Money, cards & more.'],
    'pay-verification':['Verification Log','Transaction confirmations and balance updates.'],
    'pay-receipts':['Receipts','Auto-generated receipts for completed payments.'],
    'followups':['Follow-Up Reminders','Automated SMS, WhatsApp & email payment reminders.'],
    'calendar':['Calendar Sync','Google Calendar events and countdown reminders.'],
    'report-financial':['Financial Reports','Contribution summary, outstanding balances & collection progress.'],
    'report-attendance':['Attendance Reports','RSVP summary and attendance percentage by category.'],
    'report-event':['Event Performance','Communication statistics and payment performance.'],
    'notifications':['Notification Center','SMS, WhatsApp and email notification history.'],
    'users-all':['All Users','Every account on the platform.'],
    'users-roles':['Roles & Permissions','Define what each role can see and do.'],
    'settings':['Settings','Workspace, billing and integration preferences.']
  },

  /* ---------------- Sidebar: collapse + submenu + mobile ---------------- */
  toggleSidebar(){
    if(window.innerWidth <= 1024){
      SEMCTS.toggleMobileSidebar();
      return;
    }
    SEMCTS.state.sidebarCollapsed = !SEMCTS.state.sidebarCollapsed;
    document.getElementById('appShell').classList.toggle('is-collapsed', SEMCTS.state.sidebarCollapsed);
  },
  toggleMobileSidebar(force){
    const shell = document.getElementById('appShell');
    SEMCTS.state.mobileSidebarOpen = (force !== undefined) ? force : !SEMCTS.state.mobileSidebarOpen;
    shell.classList.toggle('sidebar-mobile-open', SEMCTS.state.mobileSidebarOpen);
  },
  toggleSubmenu(linkEl){
    const item = linkEl.closest('.nav-item');
    const wasOpen = item.classList.contains('is-open');
    // Keep all submenus open until manually closed by user
    item.classList.toggle('is-open', !wasOpen);
    // Save state to localStorage
    this.saveSubmenuStates();
  },

  saveSubmenuStates() {
    const openSubmenus = [];
    document.querySelectorAll('.sidebar-nav .nav-item.is-open[data-submenu-id]').forEach(item => {
      openSubmenus.push(item.dataset.submenuId);
    });
    localStorage.setItem('semcts_open_submenus', JSON.stringify(openSubmenus));
  },

  restoreSubmenuStates() {
    let openSubmenus = [];
    try {
      openSubmenus = JSON.parse(localStorage.getItem('semcts_open_submenus') || '[]');
    } catch (e) {
      openSubmenus = [];
    }

    // First, check if we have an active sublink and ensure its parent is open
    const activeSublink = document.querySelector('.sidebar-nav .nav-sublink.is-active');
    if (activeSublink) {
      const parentItem = activeSublink.closest('.nav-item[data-submenu-id]');
      if (parentItem && !openSubmenus.includes(parentItem.dataset.submenuId)) {
        openSubmenus.push(parentItem.dataset.submenuId);
        localStorage.setItem('semcts_open_submenus', JSON.stringify(openSubmenus));
      }
    }

    // Then open all saved open submenus
    openSubmenus.forEach(submenuId => {
      const item = document.querySelector(`.sidebar-nav .nav-item[data-submenu-id="${submenuId}"]`);
      if (item) {
        item.classList.add('is-open');
      }
    });
  },

  saveSidebarScrollPosition() {
    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
      localStorage.setItem('semcts_sidebar_scroll_top', sidebarNav.scrollTop.toString());
    }
  },

  restoreSidebarScrollPosition() {
    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
      const savedScrollTop = parseInt(localStorage.getItem('semcts_sidebar_scroll_top') || '0', 10);
      // Wait a frame for the DOM to be fully ready before scrolling
      requestAnimationFrame(() => {
        sidebarNav.scrollTop = savedScrollTop;
      });
    }
  },

  initSidebarScrollTracking() {
    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
      // Use a debounce to save scroll position to localStorage (only after user stops scrolling for 100ms)
      let scrollDebounceTimer = null;
      const self = this;
      sidebarNav.addEventListener('scroll', () => {
        if (scrollDebounceTimer) {
          clearTimeout(scrollDebounceTimer);
        }
        scrollDebounceTimer = setTimeout(() => {
          self.saveSidebarScrollPosition();
        }, 100);
      });
    }
  },

  /* ---------------- Wire up nav clicks generically ---------------- */
  initNav(){
    document.querySelectorAll('.sidebar-nav .nav-sublink, .sidebar-nav > .nav-item:not([data-submenu]) > .nav-link').forEach(el=>{
      // already has onclick="SEMCTS.go(...)" inline in markup for some; this hook covers data-route based ones
    });
  },

  /* ---------------- Profile Dropdown ---------------- */
  toggleProfileDropdown(){
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) {
      dropdown.classList.toggle('active');
      localStorage.setItem('semcts_profile_open', dropdown.classList.contains('active'));
    }
  },
  closeProfileDropdown(){
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) {
      dropdown.classList.remove('active');
      localStorage.setItem('semcts_profile_open', 'false');
    }
  },
  handleLogout(e) {
    e.preventDefault();
    SEMCTS.toast('Logging out', 'See you soon!', 'info');
    localStorage.clear(); // Clear all saved state (mode, theme, menus, etc.)
    setTimeout(() => {
      document.getElementById('logout-form').submit();
    }, 1000);
  },

  /* ---------------- Light / Dark mode ---------------- */
  toggleMode(){
    SEMCTS.setMode(SEMCTS.state.mode === 'dark' ? 'light' : 'dark');
  },
  setMode(mode){
    SEMCTS.state.mode = mode;
    localStorage.setItem('semcts_mode', mode);
    document.documentElement.setAttribute('data-mode', mode);
    document.getElementById('tcModeDark')?.classList.toggle('is-active', mode==='dark');
    document.getElementById('tcModeLight')?.classList.toggle('is-active', mode==='light');
    const iconPath = mode === 'dark'
      ? '<circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>'
      : '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/>';
    const am = document.getElementById('appModeIcon'); if (am) am.innerHTML = iconPath;
    const lm = document.getElementById('authModeIcon'); if (lm) lm.innerHTML = iconPath;
  },

  /* ---------------- Theme Customizer ---------------- */
  openDrawer(id){
    document.getElementById(id+'Scrim').classList.add('active');
  },
  closeDrawer(id){
    document.getElementById(id+'Scrim').classList.remove('active');
  },
  setVar(varName, hex, hexLabelId){
    document.documentElement.style.setProperty(varName, hex);
    if(hexLabelId) document.getElementById(hexLabelId).textContent = hex.toUpperCase();
    document.querySelectorAll('.tc-preset.is-selected').forEach(p=>p.classList.remove('is-selected'));
    
    // Save to state and localStorage
    const varMap = {
      '--header-bg': 'headerBg',
      '--header-fg': 'headerFg',
      '--sidebar-bg': 'sidebarBg',
      '--sidebar-fg': 'sidebarFg',
      '--sidebar-active': 'sidebarActive',
      '--footer-bg': 'footerBg',
      '--footer-fg': 'footerFg'
    };
    if(varMap[varName]) {
      if(!SEMCTS.state.currentTheme) SEMCTS.state.currentTheme = {...SEMCTS.state.defaultTheme};
      SEMCTS.state.currentTheme[varMap[varName]] = hex;
      localStorage.setItem('semcts_theme', JSON.stringify(SEMCTS.state.currentTheme));
    }
  },
  applyPreset(name, el){
    const p = SEMCTS.presets[name];
    if(!p) return;
    SEMCTS.setVar('--header-bg', p.headerBg, 'hexHeaderBg');
    SEMCTS.setVar('--header-fg', p.headerFg, 'hexHeaderFg');
    SEMCTS.setVar('--sidebar-bg', p.sidebarBg, 'hexSidebarBg');
    SEMCTS.setVar('--sidebar-fg', p.sidebarFg, 'hexSidebarFg');
    SEMCTS.setVar('--sidebar-active', p.sidebarActive, 'hexSidebarActive');
    SEMCTS.setVar('--footer-bg', p.footerBg, 'hexFooterBg');
    SEMCTS.setVar('--footer-fg', p.footerFg, 'hexFooterFg');
    
    // Save preset to localStorage
    SEMCTS.state.currentTheme = {...p};
    localStorage.setItem('semcts_theme', JSON.stringify(SEMCTS.state.currentTheme));
    
    // sync swatch inputs visually
    const map = {hexHeaderBg:p.headerBg, hexHeaderFg:p.headerFg, hexSidebarBg:p.sidebarBg, hexSidebarFg:p.sidebarFg, hexSidebarActive:p.sidebarActive, hexFooterBg:p.footerBg, hexFooterFg:p.footerFg};
    Object.entries(map).forEach(([labelId,hex])=>{
      const label = document.getElementById(labelId);
      if(label){
        label.textContent = hex.toUpperCase();
        const swatch = label.nextElementSibling;
        if(swatch){
          swatch.style.background = hex;
          const input = swatch.querySelector('input[type=color]');
          if(input) input.value = hex;
        }
      }
    });
    document.querySelectorAll('.tc-preset').forEach(p=>p.classList.remove('is-selected'));
    if(el) el.classList.add('is-selected');
  },
  resetTheme(){
    SEMCTS.state.currentTheme = null;
    localStorage.removeItem('semcts_theme');
    SEMCTS.applyPreset('teal', document.querySelector('.tc-preset'));
    SEMCTS.toast('Theme reset','Restored the default Teal & Gold theme.','success');
  },

  /* ---------------- Password visibility + strength ---------------- */
  togglePw(inputId, btn){
    const input = document.getElementById(inputId);
    const isPw = input.type === 'password';
    input.type = isPw ? 'text' : 'password';
    btn.style.color = isPw ? 'var(--gold)' : '';
  },
  checkPwStrength(val, barsId, labelId){
    barsId = barsId || 'pwStrengthBars';
    labelId = labelId || 'pwStrengthLabel';
    const bars = document.querySelectorAll('#'+barsId+' .pw-strength-seg');
    const label = document.getElementById(labelId);
    if(!bars.length) return;
    let score = 0;
    if(val.length >= 8) score++;
    if(/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
    if(/\d/.test(val)) score++;
    if(/[^A-Za-z0-9]/.test(val)) score++;
    bars.forEach((b,i)=>{ b.className = 'pw-strength-seg'; });
    let cls = 'on-weak', text = 'Weak — try adding numbers and symbols';
    if(score >= 4){ cls='on-strong'; text='Strong password'; }
    else if(score >= 2){ cls='on-fair'; text='Fair — add an uppercase letter or symbol'; }
    if(val.length === 0){ text='Use 8+ characters with a number & symbol'; }
    bars.forEach((b,i)=>{ if(i < score) b.classList.add(cls); });
    if(label) label.textContent = text;
  },

  /* ---------------- Register role chips ---------------- */
  selectChip(el){
    el.parentElement.querySelectorAll('.chip').forEach(c=>c.classList.remove('is-selected'));
    el.classList.add('is-selected');
    SEMCTS.state.selectedRole = el.dataset.role;
  },

  /* ---------------- Reset password 3-step flow ---------------- */
  resetFlowReset(){
    document.getElementById('resetStep1').style.display='';
    document.getElementById('resetStep2').style.display='none';
    document.getElementById('resetStep3').style.display='none';
    ['resetStepBar1','resetStepBar2','resetStepBar3'].forEach((id,i)=>{
      const el = document.getElementById(id);
      el.classList.remove('is-done','is-active');
      if(i===0) el.classList.add('is-active');
    });
  },
  resetGoStep(step, e){
    if(e) e.preventDefault();
    [1,2,3].forEach(n=>{
      const sec = document.getElementById('resetStep'+n);
      if(sec) sec.style.display = (n===step) ? '' : 'none';
      const bar = document.getElementById('resetStepBar'+n);
      if(bar){
        bar.classList.remove('is-active','is-done');
        if(n < step) bar.classList.add('is-done');
        if(n === step) bar.classList.add('is-active');
      }
    });
    if(step === 2) SEMCTS.toast('Code sent','A 6-digit verification code was sent to your email and phone.','success');
    return false;
  },
  handleResetComplete(e){
    e.preventDefault();
    const p1 = document.getElementById('newPw1').value;
    const p2 = document.getElementById('newPw2').value;
    if(p1 !== p2){
      SEMCTS.toast('Passwords do not match','Please re-enter matching passwords.','danger');
      return false;
    }
    SEMCTS.toast('Password updated','You can now sign in with your new password.','success');
    setTimeout(()=> SEMCTS.router.go('login'), 900);
    return false;
  },

  /* ---------------- Auth form handlers (demo — no backend) ---------------- */
  handleLogin(e){
    e.preventDefault();
    SEMCTS.toast('Signing in…','Welcome back to SEMCTS.','success');
    setTimeout(()=>{ SEMCTS.router.go('app'); SEMCTS.navigate('dashboard'); }, 700);
    return false;
  },
  handleRegister(e){
    e.preventDefault();
    SEMCTS.toast('Account created','Welcome to SEMCTS — let\'s set up your first event.','success');
    setTimeout(()=>{ SEMCTS.router.go('app'); SEMCTS.navigate('dashboard'); }, 700);
    return false;
  },

  /* ---------------- Toasts ---------------- */
  toast(title, msg, type){
    type = type || 'info';
    const colors = { success:'var(--success)', danger:'var(--danger)', warn:'var(--warn)', info:'var(--gold)' };
    const stack = document.getElementById('toastStack');
    const t = document.createElement('div');
    t.className = 'toast';
    t.style.borderLeftColor = colors[type] || colors.info;
    t.innerHTML = `
      <div style="color:${colors[type]||colors.info};flex-shrink:0;margin-top:1px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
      </div>
      <div>
        <div class="toast-title">${title}</div>
        <div class="toast-msg">${msg}</div>
      </div>
      <button class="toast-close" onclick="this.closest('.toast').remove()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>`;
    stack.appendChild(t);
    setTimeout(()=>{
      t.classList.add('is-leaving');
      setTimeout(()=> t.remove(), 300);
    }, 4200);
  },

  /* ---------------- Dashboard entrance animation ---------------- */
  animateDashboard(){
    const ring = document.getElementById('dashRing');
    if(ring){
      ring.style.strokeDashoffset = '427';
      requestAnimationFrame(()=>{
        setTimeout(()=>{ ring.style.strokeDashoffset = '162'; }, 80);
      });
    }
  }
};

/* ---------------- Active-state tracking via event delegation ---------------- */
document.addEventListener('click', (e)=>{
  // Save submenu state when a navigation item is clicked
  const navLink = e.target.closest('.nav-link, .nav-sublink');
  if (navLink) {
    SEMCTS.saveSubmenuStates();
  }

  const sub = e.target.closest('.nav-sublink');
  if(sub){
    document.querySelectorAll('.nav-sublink.is-active').forEach(s=>s.classList.remove('is-active'));
    sub.classList.add('is-active');
    return;
  }
  const topLink = e.target.closest('.sidebar-nav > .nav-item:not([data-submenu]) > .nav-link');
  if(topLink){
    document.querySelectorAll('.nav-sublink.is-active').forEach(s=>s.classList.remove('is-active'));
    document.querySelectorAll('.sidebar-nav > .nav-item.is-active').forEach(i=>i.classList.remove('is-active'));
    topLink.closest('.nav-item').classList.add('is-active');
  }
});

/* ---------------- Keyboard: Esc closes drawer ---------------- */
document.addEventListener('keydown', (e)=>{
  if(e.key === 'Escape'){
    document.querySelectorAll('.modal-scrim.active').forEach(m=> m.classList.remove('active'));
  }
});

/* ---------------- OTP box auto-advance ---------------- */
document.addEventListener('input', (e)=>{
  if(e.target.classList.contains('otp-box')){
    if(e.target.value.length === 1){
      const next = e.target.nextElementSibling;
      if(next && next.classList.contains('otp-box')) next.focus();
    }
  }
});
document.addEventListener('keydown', (e)=>{
  if(e.target.classList && e.target.classList.contains('otp-box') && e.key === 'Backspace' && !e.target.value){
    const prev = e.target.previousElementSibling;
    if(prev && prev.classList.contains('otp-box')) prev.focus();
  }
});

/* ---------------- Initialize app ---------------- */
(function(){
  // Apply saved mode
  SEMCTS.setMode(SEMCTS.state.mode);
  
  // Apply saved theme
  if (SEMCTS.state.currentTheme) {
    const p = SEMCTS.state.currentTheme;
    SEMCTS.setVar('--header-bg', p.headerBg, 'hexHeaderBg');
    SEMCTS.setVar('--header-fg', p.headerFg, 'hexHeaderFg');
    SEMCTS.setVar('--sidebar-bg', p.sidebarBg, 'hexSidebarBg');
    SEMCTS.setVar('--sidebar-fg', p.sidebarFg, 'hexSidebarFg');
    SEMCTS.setVar('--sidebar-active', p.sidebarActive, 'hexSidebarActive');
    SEMCTS.setVar('--footer-bg', p.footerBg, 'hexFooterBg');
    SEMCTS.setVar('--footer-fg', p.footerFg, 'hexFooterFg');
    
    // Find and select the matching preset
    const presetName = Object.keys(SEMCTS.presets).find(key => 
      JSON.stringify(SEMCTS.presets[key]) === JSON.stringify(p)
    );
    if (presetName) {
      const presetEl = document.querySelector(`.tc-preset[onclick*="${presetName}"]`);
      document.querySelectorAll('.tc-preset').forEach(pEl=>pEl.classList.remove('is-selected'));
      if (presetEl) presetEl.classList.add('is-selected');
    }
  }

  // Restore submenu states FIRST, so sidebar height is correct
  SEMCTS.restoreSubmenuStates();

  // Track scroll and restore after DOM/layout is settled
  SEMCTS.initSidebarScrollTracking();

  // Wait for layout then restore scroll position
  window.addEventListener('load', function() {
    setTimeout(() => {
      SEMCTS.restoreSidebarScrollPosition();
    }, 50);
  });

  // Also restore after DOMContentLoaded (in case load event is delayed)
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
      SEMCTS.restoreSidebarScrollPosition();
    }, 50);
  });

  // Restore profile dropdown state
  const savedProfileOpen = localStorage.getItem('semcts_profile_open') === 'true';
  if (savedProfileOpen) {
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) dropdown.classList.add('active');
  }

  // Close dropdown when clicking outside
  document.addEventListener('click', function(e) {
    const profile = document.getElementById('headerProfile');
    const dropdown = document.getElementById('profileDropdown');
    if (profile && dropdown && !profile.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.remove('active');
      localStorage.setItem('semcts_profile_open', 'false');
    }
  });
})();

/* ---------------- Splash sequencing ---------------- */
(function(){
  // Only run the splash sequence if we're actually on a page that has the splash view
  if (!document.getElementById('view-splash')) {
    return;
  }
  
  const statuses = ['Loading guest registry…','Syncing contribution ledger…','Connecting payment gateway…','Preparing your dashboard…'];
  let i=0;
  const el = document.getElementById('splashStatus');
  const iv = setInterval(()=>{
    i++;
    if(i<statuses.length && el) el.textContent = statuses[i];
  }, 540);
  setTimeout(()=>{
    clearInterval(iv);
    const splash = document.getElementById('view-splash');
    if(splash && splash.classList.contains('active')){
      splash.classList.add('splash-exit');
      setTimeout(()=>{ SEMCTS.router.go('login'); }, 560);
    }
  }, 2600);
})();

/* ---------------- Dashboard animation on load ---------------- */
(function(){
  if (document.getElementById('dashRing')) {
    SEMCTS.animateDashboard();
  }
})();
