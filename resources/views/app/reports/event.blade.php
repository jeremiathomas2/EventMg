@extends('layouts.app-shell')

@section('title', 'Event Performance — SEMCTS')

@section('breadcrumb', 'Event Performance')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Event Performance</h1>
      <p class="page-sub">View overall event performance metrics.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <path d="M16 2v4M8 2v4M3 10h18"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Event Performance Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">View and export event performance reports.</p>
    </div>
  </div>
</div>
@endsection
