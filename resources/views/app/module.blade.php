@extends('layouts.app-shell')

@section('title', isset($title) ? $title . ' | SEMCTS' : 'Module | SEMCTS')

@section('content')
<!-- =============== GENERIC PAGE =============== -->
<div class="page-section active" id="page-generic">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">{{ $title ?? 'Module' }}</h1>
      <p class="page-sub">{{ $subtitle ?? 'This section is part of the SEMCTS module map.' }}</p>
    </div>
    <button class="btn btn-primary">Primary Action</button>
  </div>

  <div class="empty-state">
    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.2;margin-bottom:16px;">
      <rect x="3" y="3" width="18" height="18" rx="2"/>
      <path d="M9 9h6M9 13h6M9 17h4"/>
    </svg>
    <h3 class="empty-state-title">Coming Soon</h3>
    <p class="empty-state-subtitle" style="max-width:400px;margin:0 auto;">This module is part of the SEMCTS platform and will be available in a future update.</p>
  </div>
</div>
@endsection