@extends('layouts.app-shell')

@section('title', 'Notification Center — SEMCTS')

@section('breadcrumb', 'Notification Center')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Notification Center</h1>
      <p class="page-sub">View all system notifications.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="display:flex;flex-direction:column;gap:var(--space-3);">
      @for($i=0; $i<5; $i++)
      <div style="display:flex;gap:var(--space-3);padding:var(--space-4);border-radius:var(--radius-md);background:var(--bg-elevated);">
        <div style="width:40px;height:40px;border-radius:50%;background:rgba(201,162,39,0.14);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--sidebar-active);">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
        </div>
        <div style="flex:1;">
          <div style="font-weight:600;">New Payment Received</div>
          <div style="font-size:13px;color:var(--text-muted);margin-top:var(--space-1);">John Doe completed his contribution of TZS 250,000</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:var(--space-2);">{{ now()->subHours($i)->diffForHumans() }}</div>
        </div>
      </div>
      @endfor
    </div>
  </div>
</div>
@endsection
