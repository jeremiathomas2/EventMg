@extends('layouts.app-shell')

@section('title', 'Payment Methods — SEMCTS')

@section('breadcrumb', 'Payment Methods')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Payment Methods & Providers</h1>
      <p class="page-sub">Configure payment providers and methods.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <rect x="2" y="5" width="20" height="14" rx="2"/>
        <path d="M2 10h20"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Payment Methods Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Connect to payment providers like Selcom, Flutterwave, etc.</p>
    </div>
  </div>
</div>
@endsection
