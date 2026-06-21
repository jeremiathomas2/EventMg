@extends('layouts.app-shell')

@section('title', 'Calendar Sync — SEMCTS')

@section('breadcrumb', 'Calendar Sync')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Calendar Sync</h1>
      <p class="page-sub">Sync events to Google Calendar.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <path d="M16 2v4M8 2v4M3 10h18"/>
        <circle cx="8" cy="14" r="1"/>
        <circle cx="12" cy="14" r="1"/>
        <circle cx="16" cy="14" r="1"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Calendar Sync Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Sync events to Google Calendar and send reminders.</p>
    </div>
  </div>
</div>
@endsection
