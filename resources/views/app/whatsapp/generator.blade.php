@extends('layouts.app-shell')

@section('title', 'Invitation Card Generator — SEMCTS')

@section('breadcrumb', 'Card Generator')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Invitation Card Generator</h1>
      <p class="page-sub">Create custom invitation cards.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <path d="M16 2v4M8 2v4M3 10h18"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Card Generator Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Design beautiful invitation cards.</p>
    </div>
  </div>
</div>
@endsection
