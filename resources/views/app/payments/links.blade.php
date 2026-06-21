@extends('layouts.app-shell')

@section('title', 'Payment Links — SEMCTS')

@section('breadcrumb', 'Payment Links')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Payment Links</h1>
      <p class="page-sub">Generate payment links for guests.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
        <path d="M14 11a5 5 0 0 0-7.54.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Payment Links Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Generate and share secure payment links.</p>
    </div>
  </div>
</div>
@endsection
