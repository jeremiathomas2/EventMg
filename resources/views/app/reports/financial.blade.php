@extends('layouts.app-shell')

@section('title', 'Financial Reports — SEMCTS')

@section('breadcrumb', 'Financial Reports')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Financial Reports</h1>
      <p class="page-sub">View financial reports and analytics.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M3 3v18h18"/>
        <path d="M18 17V9M13 17V5M8 17v-3"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Financial Reports Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">View and export financial reports.</p>
    </div>
  </div>
</div>
@endsection
