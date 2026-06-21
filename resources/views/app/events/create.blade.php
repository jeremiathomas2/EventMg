@extends('layouts.app-shell')

@section('title', 'Create Event — SEMCTS')

@section('breadcrumb', 'Create Event')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Create New Event</h1>
      <p class="page-sub">Set up a new event and start managing guests.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <form onsubmit="SEMCTS.toast('Event','Event creation coming soon!','success'); return false;">
      <div style="display:flex;flex-direction:column;gap:var(--space-5);">
        <div class="form-group">
          <label class="form-label">Event Name</label>
          <input type="text" class="form-input" placeholder="Enter event name">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);">
          <div class="form-group">
            <label class="form-label">Event Type</label>
            <select class="form-input">
              <option>Wedding</option>
              <option>Graduation</option>
              <option>Birthday</option>
              <option>Corporate</option>
              <option>Religious</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Date</label>
            <input type="date" class="form-input">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Venue</label>
          <input type="text" class="form-input" placeholder="Enter venue">
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea class="form-input" rows="4" placeholder="Enter description"></textarea>
        </div>
        <div style="display:flex;gap:var(--space-3);justify-content:flex-end;">
          <button type="button" class="btn btn-outline" onclick="window.location.href='{{ route('app.events.all') }}'">Cancel</button>
          <button type="submit" class="btn btn-primary">Create Event</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
