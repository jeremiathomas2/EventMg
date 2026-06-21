@extends('layouts.app-shell')

@section('title', 'Event Templates — SEMCTS')

@section('breadcrumb', 'Event Templates')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Event Templates</h1>
      <p class="page-sub">Use pre-built templates for quick event setup.</p>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:var(--space-4);">
    @foreach(['Wedding', 'Graduation', 'Birthday', 'Corporate', 'Religious'] as $template)
      <div class="card card-hover-lift">
        <div style="height:120px;background:linear-gradient(135deg,var(--header-bg),var(--sidebar-bg));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--sidebar-active);">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
          </svg>
        </div>
        <div style="padding-top:var(--space-4);">
          <div style="font-size:15px;font-weight:700;">{{ $template }} Template</div>
          <p style="font-size:13px;color:var(--text-muted);margin:var(--space-2) 0 var(--space-4);">Quick setup for {{ strtolower($template) }} events</p>
          <button class="btn btn-outline" style="width:100%;" onclick="SEMCTS.toast('Template','Using {{ $template }} template!','success')">Use Template</button>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
