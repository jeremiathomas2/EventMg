@extends('layouts.app-shell')

@section('title', 'Installment Plans — SEMCTS')

@section('breadcrumb', 'Installment Plans')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Installment Plans</h1>
      <p class="page-sub">Create installment plans for guests.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div style="text-align:center;padding:var(--space-12);">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-muted);margin-bottom:var(--space-4);">
        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
      </svg>
      <div style="font-size:18px;font-weight:700;">Installment Plans Coming Soon</div>
      <p style="color:var(--text-muted);margin-top:var(--space-2);">Allow guests to pay in installments.</p>
    </div>
  </div>
</div>
@endsection
