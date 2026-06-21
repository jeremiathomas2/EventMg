@extends('layouts.app-shell')

@section('title', 'Scheduled SMS — SEMCTS')

@section('breadcrumb', 'Scheduled SMS')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Scheduled SMS</h1>
      <p class="page-sub">View and manage your scheduled SMS.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 7v5l3 3"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Scheduled SMS Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Schedule SMS to send at a later time.</p>
    </div>
  </div>
</div>
@endsection
