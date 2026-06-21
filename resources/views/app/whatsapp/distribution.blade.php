@extends('layouts.app-shell')

@section('title', 'Card Distribution — SEMCTS')

@section('breadcrumb', 'Card Distribution')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Card Distribution</h1>
      <p class="page-sub">Send invitation cards via WhatsApp.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">WhatsApp Distribution Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Send cards to guests in bulk or individually.</p>
    </div>
  </div>
</div>
@endsection
