@extends('layouts.app-shell')

@section('title', 'Contribution Classes — SEMCTS')

@section('breadcrumb', 'Contribution Classes')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Contribution Classes</h1>
      <p class="page-sub">Define contribution tiers for your event.</p>
    </div>
    <button class="btn btn-primary" onclick="SEMCTS.toast('Class','Add class coming soon!','info')">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
      Add Class
    </button>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:var(--space-4);">
    @foreach($classes as $class)
    <div class="card card-hover-lift">
      <div style="display:flex;align-items:center;gap:var(--space-4);">
        <div style="width:48px;height:48px;border-radius:50%;background:rgba(201,162,39,0.14);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--gold);">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
          </svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:15px;font-weight:700;">{{ $class->name }}</div>
          <div style="font-size:13px;color:var(--text-muted);">TZS {{ number_format($class->amount, 0, ',', '.') }}</div>
        </div>
      </div>
      <div style="margin-top:var(--space-4);display:flex;gap:var(--space-2);">
        <button class="btn btn-outline" style="flex:1;" onclick="SEMCTS.toast('Class','Edit class coming soon!','info')">Edit</button>
        <button class="btn btn-outline" style="color:var(--danger);border-color:var(--border-danger);" onclick="SEMCTS.toast('Class','Delete class coming soon!','info')">Delete</button>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection
