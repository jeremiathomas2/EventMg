@extends('layouts.app-shell')

@section('title', 'Import Guests — SEMCTS')

@section('breadcrumb', 'Import Guests')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Import Guests</h1>
      <p class="page-sub">Import guests from Excel, CSV, or Google Contacts.</p>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:var(--space-4);">
    <div class="card card-hover-lift">
      <div style="height:140px;border-radius:var(--radius-md);border:2px dashed var(--border-subtle);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:var(--space-3);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);">
          <path d="M12 16v-5"/>
          <path d="M16 12l-4-4-4 4"/>
          <path d="M21 12a9 9 0 0 1-18 0"/>
        </svg>
        <div style="font-size:14px;color:var(--text-muted);">Click or drag file here</div>
        <div style="font-size:12px;color:var(--text-muted);">Excel (.xlsx), CSV (.csv)</div>
      </div>
      <div style="margin-top:var(--space-4);">
        <button class="btn btn-primary" style="width:100%;" onclick="SEMCTS.toast('Import','Import feature coming soon!','info')">Select File</button>
      </div>
    </div>

    <div class="card card-hover-lift">
      <div style="height:140px;border-radius:var(--radius-md);border:1px solid var(--border-subtle);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:var(--space-3);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--sidebar-active);">
          <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
        </svg>
        <div style="font-size:14px;">Google Contacts</div>
      </div>
      <div style="margin-top:var(--space-4);">
        <button class="btn btn-outline" style="width:100%;" onclick="SEMCTS.toast('Google Contacts','Google Contacts integration coming soon!','info')">Connect Google</button>
      </div>
    </div>
  </div>
</div>
@endsection
