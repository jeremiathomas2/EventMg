@extends('layouts.app-shell')

@section('title', 'Compose SMS — SEMCTS')

@section('breadcrumb', 'Compose SMS')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Compose SMS</h1>
      <p class="page-sub">Create and send SMS invitations.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">SMS Composer Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Compose and send bulk SMS invitations.</p>
    </div>
  </div>
</div>
@endsection
