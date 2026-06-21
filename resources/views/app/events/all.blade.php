@extends('layouts.app-shell')

@section('title', 'All Events — SEMCTS')

@section('breadcrumb', 'All Events')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">All Events</h1>
      <p class="page-sub">Manage and track all your events.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('app.events.create') }}">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
      New Event
    </a>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Event Name</th>
            <th>Type</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($events as $event)
          <tr>
            <td>{{ $event->name }}</td>
            <td>{{ $event->type }}</td>
            <td>{{ $event->date }}</td>
            <td>{{ $event->venue }}</td>
            <td>
              <span class="badge badge-{{ $event->status === 'active' ? 'success' : 'info' }}">{{ ucfirst($event->status) }}</span>
            </td>
            <td>
              <a href="#" class="card-action" onclick="SEMCTS.toast('Event','Event details coming soon!','info')">View →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
