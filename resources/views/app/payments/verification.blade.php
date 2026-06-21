@extends('layouts.app-shell')

@section('title', 'Payment Verification — SEMCTS')

@section('breadcrumb', 'Payment Verification')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Payment Verification</h1>
      <p class="page-sub">Verify and log payments.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M9 11l3 3L22 4"/>
        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Payment Verification Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Verify and log payments manually or automatically.</p>
    </div>
  </div>
</div>
@endsection
