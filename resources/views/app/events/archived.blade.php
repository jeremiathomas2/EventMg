@extends('layouts.app-shell')

@section('title', 'Archived Events — SEMCTS')

@section('breadcrumb', 'Archived Events')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Archived Events</h1>
      <p class="page-sub">View all your archived events.</p>
    </div>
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
            <th></th>
          </tr>
        </thead>
        <tbody>
          @if($events->isEmpty())
            <tr>
              <td colspan="5" style="text-align:center;color:var(--text-muted);padding:var(--space-8) 0;">No archived events</td>
            </tr>
          @else
            @foreach($events as $event)
            <tr>
              <td>{{ $event->name }}</td>
              <td>{{ $event->type }}</td>
              <td>{{ $event->date }}</td>
              <td>{{ $event->venue }}</td>
              <td>
                <a href="#" class="card-action" onclick="SEMCTS.toast('Event','Unarchive coming soon!','info')">Unarchive →</a>
              </td>
            </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
