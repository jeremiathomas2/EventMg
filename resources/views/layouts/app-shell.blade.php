<!DOCTYPE html>
<html lang="en">
<head>
  <script>
    // Set mode as early as possible to prevent flash
    (function() {
      try {
        const savedMode = localStorage.getItem('semcts_mode');
        document.documentElement.className = '';
        if (savedMode) {
          document.documentElement.setAttribute('data-mode', savedMode);
        } else {
          document.documentElement.setAttribute('data-mode', 'dark');
        }
      } catch (e) {
        document.documentElement.setAttribute('data-mode', 'dark');
      }
    })();
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'SEMCTS — Smart Event Management & Contribution Tracking')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,500&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div id="app-root">
<!-- ============================================================
     MAIN APPLICATION SHELL
     ============================================================ -->
<section id="view-app" class="view active">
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
      <div class="nav-item @if(Request::routeIs('app.dashboard')) is-active @endif">
        <a class="nav-link" href="{{ route('app.dashboard') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
          <span class="nav-link-label">Dashboard</span>
        </a>
      </div>

      <div class="sidebar-group-label">Event & Guests</div>

      <div class="nav-item @if(Request::routeIs('app.events.*')) is-active @endif" data-submenu data-submenu-id="events">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          <span class="nav-link-label">Event Management</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.events.all')) is-active @endif" href="{{ route('app.events.all') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            All Events
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.events.create')) is-active @endif" href="{{ route('app.events.create') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Create Event
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.events.archived')) is-active @endif" href="{{ route('app.events.archived') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/><path d="M10 12h4"/></svg>
            Archived Events
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.events.templates')) is-active @endif" href="{{ route('app.events.templates') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><path d="M14 2v6h6"/></svg>
            Event Templates
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.guests.*')) is-active @endif" data-submenu data-submenu-id="guests">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="nav-link-label">Guest Management</span>
          <span class="nav-badge">312</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.guests.all')) is-active @endif" href="{{ route('app.guests.all') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Guest List
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.guests.import')) is-active @endif" href="{{ route('app.guests.import') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16v-5"/><path d="M16 12l-4-4-4 4"/><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Import Guests
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.guests.categories')) is-active @endif" href="{{ route('app.guests.categories') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h6v10H3z"/><path d="M15 7h6v4h-6z"/><path d="M15 15h6v2h-6z"/></svg>
            Categories
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.guests.rsvp')) is-active @endif" href="{{ route('app.guests.rsvp') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            RSVP Tracker
          </a>
        </div>
      </div>

      <div class="sidebar-group-label">Invitations</div>

      <div class="nav-item @if(Request::routeIs('app.sms.*')) is-active @endif" data-submenu data-submenu-id="sms">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
          <span class="nav-link-label">SMS Invitations</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.sms.compose')) is-active @endif" href="{{ route('app.sms.compose') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
            Compose & Send
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.sms.templates')) is-active @endif" href="{{ route('app.sms.templates') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><path d="M14 2v6h6"/></svg>
            Templates
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.sms.tracking')) is-active @endif" href="{{ route('app.sms.tracking') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            Delivery Tracking
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.sms.schedule')) is-active @endif" href="{{ route('app.sms.schedule') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
            Scheduled SMS
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.whatsapp.*')) is-active @endif" data-submenu data-submenu-id="whatsapp">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          <span class="nav-link-label">WhatsApp Cards</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.whatsapp.generator')) is-active @endif" href="{{ route('app.whatsapp.generator') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            Card Generator
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.whatsapp.templates')) is-active @endif" href="{{ route('app.whatsapp.templates') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><path d="M14 2v6h6"/></svg>
            Card Templates
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.whatsapp.distribution')) is-active @endif" href="{{ route('app.whatsapp.distribution') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6l-10 7L2 6"/></svg>
            Distribution
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.rsvp')) is-active @endif">
        <a class="nav-link" href="{{ route('app.rsvp') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 0 0 1 2-2h11"/></svg>
          <span class="nav-link-label">RSVP Confirmation</span>
        </a>
      </div>

      <div class="sidebar-group-label">Contributions</div>

      <div class="nav-item @if(Request::routeIs('app.contrib.*')) is-active @endif" data-submenu data-submenu-id="contributions">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 9.5c0-1.4 1.3-2.5 3-2.5s3 1.1 3 2.5-1.3 2-3 2.5-3 1.1-3 2.5 1.3 2.5 3 2.5 3-1.1 3-2.5"/></svg>
          <span class="nav-link-label">Contribution Mgmt</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.contrib.classes')) is-active @endif" href="{{ route('app.contrib.classes') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h6v10H3z"/><path d="M15 7h6v4h-6z"/><path d="M15 15h6v2h-6z"/></svg>
            Contribution Classes
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.contrib.planning')) is-active @endif" href="{{ route('app.contrib.planning') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Planning
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.contrib.tracking')) is-active @endif" href="{{ route('app.contrib.tracking') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 9.5c0-1.4 1.3-2.5 3-2.5s3 1.1 3 2.5-1.3 2-3 2.5-3 1.1-3 2.5 1.3 2.5 3 2.5 3-1.1 3-2.5"/></svg>
            Tracking
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.contrib.installments')) is-active @endif" href="{{ route('app.contrib.installments') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            Installment Plans
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.payments.*')) is-active @endif" data-submenu data-submenu-id="payments">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
          <span class="nav-link-label">Payment Gateway</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.payments.links')) is-active @endif" href="{{ route('app.payments.links') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
            Payment Links
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.payments.methods')) is-active @endif" href="{{ route('app.payments.methods') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
            Methods & Providers
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.payments.verification')) is-active @endif" href="{{ route('app.payments.verification') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
            Verification Log
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.payments.receipts')) is-active @endif" href="{{ route('app.payments.receipts') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><path d="M14 2v6h6"/></svg>
            Receipts
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.followups')) is-active @endif">
        <a class="nav-link" href="{{ route('app.followups') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="nav-link-label">Follow-Up Reminders</span>
          <span class="nav-badge">7</span>
        </a>
      </div>

      <div class="sidebar-group-label">Schedule & Reports</div>

      <div class="nav-item @if(Request::routeIs('app.calendar')) is-active @endif">
        <a class="nav-link" href="{{ route('app.calendar') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><circle cx="8" cy="14" r="1"/><circle cx="12" cy="14" r="1"/><circle cx="16" cy="14" r="1"/></svg>
          <span class="nav-link-label">Calendar Sync</span>
        </a>
      </div>

      <div class="nav-item @if(Request::routeIs('app.reports.*')) is-active @endif" data-submenu data-submenu-id="reports">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
          <span class="nav-link-label">Reports & Analytics</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.reports.financial')) is-active @endif" href="{{ route('app.reports.financial') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
            Financial Reports
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.reports.attendance')) is-active @endif" href="{{ route('app.reports.attendance') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            Attendance Reports
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.reports.event')) is-active @endif" href="{{ route('app.reports.event') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            Event Performance
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.notifications')) is-active @endif">
        <a class="nav-link" href="{{ route('app.notifications') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
          <span class="nav-link-label">Notification Center</span>
        </a>
      </div>

      <div class="sidebar-group-label">Administration</div>

      <div class="nav-item @if(Request::routeIs('app.users.*')) is-active @endif" data-submenu data-submenu-id="users">
        <a class="nav-link" onclick="SEMCTS.toggleSubmenu(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
          <span class="nav-link-label">User Management</span>
          <svg class="nav-link-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <div class="nav-submenu">
          <a class="nav-sublink @if(Request::routeIs('app.users.all')) is-active @endif" href="{{ route('app.users.all') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/><path d="M16 3.13a4 4 0 010 7.75M21 21v-2a4 4 0 00-3-3.87"/></svg>
            All Users
          </a>
          <a class="nav-sublink @if(Request::routeIs('app.users.roles')) is-active @endif" href="{{ route('app.users.roles') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h8M8 18h4"/></svg>
            Roles & Permissions
          </a>
        </div>
      </div>

      <div class="nav-item @if(Request::routeIs('app.settings')) is-active @endif">
        <a class="nav-link" href="{{ route('app.settings') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          <span class="nav-link-label">Settings</span>
        </a>
      </div>
    </nav>

    <div class="sidebar-footer-card">
      <div class="sidebar-footer-card-title">Wedding of Mary & Peter</div>
      <div class="sidebar-footer-card-text">62% of contribution target reached · 18 days to go</div>
      <button onclick="window.location.href='{{ route('app.dashboard') }}'">View Event</button>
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
        <span class="breadcrumb-item is-current" id="breadcrumbCurrent">@yield('breadcrumb', 'Dashboard')</span>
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
      <div class="header-profile" id="headerProfile" onclick="SEMCTS.toggleProfileDropdown()">
        <div class="avatar">AM</div>
        <div>
          <div class="header-profile-name">Amina M.</div>
          <div class="header-profile-role">Event Organizer</div>
        </div>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
      </div>
      <!-- Profile Dropdown -->
      <div class="profile-dropdown" id="profileDropdown">
        <div class="profile-dropdown-header">
          <div class="avatar avatar-lg">AM</div>
          <div>
            <div class="profile-dropdown-name">Amina M.</div>
            <div class="profile-dropdown-email">amina@example.com</div>
          </div>
        </div>
        <div class="profile-dropdown-divider"></div>
        <a href="{{ route('app.settings') }}" class="profile-dropdown-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          Settings
        </a>
        <a href="{{ route('app.users.all') }}" class="profile-dropdown-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><rect x="7" y="10" width="10" height="2"/><rect x="7" y="14" width="10" height="2"/><rect x="7" y="18" width="6" height="2"/></svg>
          Manage Users
        </a>
        <div class="profile-dropdown-divider"></div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        <a href="#" onclick="SEMCTS.handleLogout(event);" class="profile-dropdown-item profile-dropdown-item-danger">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
          Logout
        </a>
      </div>
    </div>
  </header>

  <!-- ---------- MAIN CANVAS ---------- -->
  <main class="app-main" id="appMain">
    @yield('content')
  </main>

  <!-- ---------- FOOTER ---------- -->
  <footer class="app-footer">
    <div class="footer-links">
      <a href="#" onclick="SEMCTS.toast('Help','Help documentation coming soon!','info')">Help</a>
      <a href="#" onclick="SEMCTS.toast('Privacy','Privacy policy coming soon!','info')">Privacy</a>
      <a href="#" onclick="SEMCTS.toast('Terms','Terms of service coming soon!','info')">Terms</a>
    </div>
    <div class="footer-status">
      <span class="pulse-dot"></span>
      <span>All systems operational</span>
    </div>
  </footer>
</div>
</section>

</div><!-- /app-root -->

<!-- ============================================================
     TOAST STACK
     ============================================================ -->
<div class="toast-stack" id="toastStack"></div>

<!-- ============================================================
     THEME CUSTOMIZER DRAWER
     ============================================================ -->
<div class="modal-scrim" id="themeDrawerScrim" onclick="SEMCTS.closeDrawer('themeDrawer')">
  <div class="drawer" onclick="event.stopPropagation()">
    <div class="drawer-head">
      <h2 class="drawer-title h-display">Customize Theme</h2>
      <button class="drawer-close" onclick="SEMCTS.closeDrawer('themeDrawer')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <p class="drawer-sub">Tweak colors to match your brand or event theme.</p>
    <div class="tc-section">
      <div class="tc-label">Mode</div>
      <div class="tc-mode-row">
        <button class="tc-mode-btn" onclick="SEMCTS.setMode('dark')" id="tcModeDark">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
          Dark
        </button>
        <button class="tc-mode-btn" onclick="SEMCTS.setMode('light')" id="tcModeLight">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          Light
        </button>
      </div>
    </div>
    <div class="tc-section">
      <div class="tc-label">Theme Colors</div>
      <div class="tc-color-row">
        <div class="tc-color-name">Header</div>
        <div class="tc-color-input-wrap">
          <span id="hexHeaderBg" class="tc-hex">#0F2A2E</span>
          <div class="tc-swatch" style="background:var(--header-bg)"><input type="color" value="#0F2A2E" onchange="SEMCTS.setVar('--header-bg', this.value, 'hexHeaderBg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <div class="tc-color-name">Sidebar</div>
        <div class="tc-color-input-wrap">
          <span id="hexSidebarBg" class="tc-hex">#15363B</span>
          <div class="tc-swatch" style="background:var(--sidebar-bg)"><input type="color" value="#15363B" onchange="SEMCTS.setVar('--sidebar-bg', this.value, 'hexSidebarBg')"></div>
        </div>
      </div>
      <div class="tc-color-row">
        <div class="tc-color-name">Accent</div>
        <div class="tc-color-input-wrap">
          <span id="hexSidebarActive" class="tc-hex">#C9A227</span>
          <div class="tc-swatch" style="background:var(--sidebar-active)"><input type="color" value="#C9A227" onchange="SEMCTS.setVar('--sidebar-active', this.value, 'hexSidebarActive')"></div>
        </div>
      </div>
    </div>
    <div class="tc-section">
      <div class="tc-label">Presets</div>
      <div class="tc-preset-grid">
        <div class="tc-preset" onclick="SEMCTS.applyPreset('teal', this)">
          <span style="background:#0F2A2E"></span>
          <span style="background:#15363B"></span>
          <span style="background:#C9A227"></span>
          <span style="background:#FAF7F0"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('plum', this)">
          <span style="background:#2E1433"></span>
          <span style="background:#3D1C44"></span>
          <span style="background:#C2613F"></span>
          <span style="background:#F6EEF7"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('navy', this)">
          <span style="background:#0B1B33"></span>
          <span style="background:#122446"></span>
          <span style="background:#4C8DFF"></span>
          <span style="background:#EAF1FF"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('forest', this)">
          <span style="background:#102016"></span>
          <span style="background:#16301F"></span>
          <span style="background:#D9A441"></span>
          <span style="background:#EFF6F1"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('charcoal', this)">
          <span style="background:#1C1C1C"></span>
          <span style="background:#262626"></span>
          <span style="background:#E0654F"></span>
          <span style="background:#F5F5F5"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('wine', this)">
          <span style="background:#2B0F18"></span>
          <span style="background:#3A1622"></span>
          <span style="background:#E08FA0"></span>
          <span style="background:#FBEFF2"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('ocean', this)">
          <span style="background:#072A30"></span>
          <span style="background:#0C3A42"></span>
          <span style="background:#4FD1B5"></span>
          <span style="background:#EAFBF8"></span>
        </div>
        <div class="tc-preset" onclick="SEMCTS.applyPreset('graphite', this)">
          <span style="background:#23272B"></span>
          <span style="background:#2E3338"></span>
          <span style="background:#C9A227"></span>
          <span style="background:#F2F2F2"></span>
        </div>
      </div>
    </div>
    <button class="tc-reset-btn" onclick="SEMCTS.resetTheme()">Reset to Default</button>
  </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>