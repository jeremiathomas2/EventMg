@extends('layouts.app-shell')

@section('title', 'Dashboard — SEMCTS')

@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="page-section active" id="page-dashboard">
      <div class="page-head">
        <div>
          <h1 class="page-title h-display">Good afternoon, Amina 👋</h1>
          <p class="page-sub">Here's how the Wedding of Mary & Peter is tracking today, 20 Dec 2026.</p>
        </div>
        <div style="display:flex;gap:10px;">
          <a class="btn btn-outline" href="{{ route('app.reports.financial') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
            View Reports
          </a>
          <a class="btn btn-primary" href="{{ route('app.events.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
            New Event
          </a>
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

      <div class="section-grid">
        <div class="card card-hover-lift">
          <div class="card-head">
            <div class="card-title h-display">Contribution Activity</div>
            <a class="card-action" href="{{ route('app.contrib.tracking') }}">View all →</a>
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
            <a class="card-action" href="{{ route('app.rsvp') }}">Details →</a>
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
            <a class="card-action" href="{{ route('app.followups') }}">Manage →</a>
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
              <div><div style="font-size:13px;font-weight:600;">3 overdue contributions</div><div style="font-size:11.5px;color:var(--text-muted);">Follow-up SMS & WhatsApp pending review</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection