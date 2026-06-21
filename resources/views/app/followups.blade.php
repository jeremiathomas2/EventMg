@extends('layouts.app-shell')

@section('title', 'Follow-Up Reminders — SEMCTS')

@section('breadcrumb', 'Follow-Up Reminders')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Follow-Up Reminders</h1>
      <p class="page-sub">Automatically send payment and event reminders.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Follow-Up Reminders Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Send automatic reminders via SMS, WhatsApp, or email.</p>
    </div>
  </div>
</div>
@endsection
