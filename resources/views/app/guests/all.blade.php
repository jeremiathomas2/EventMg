@extends('layouts.app-shell')

@section('title', 'Guest List — SEMCTS')

@section('breadcrumb', 'Guest List')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Guest List</h1>
      <p class="page-sub">Manage all your event guests.</p>
    </div>
    <div style="display:flex;gap:10px;">
      <a class="btn btn-outline" href="{{ route('app.guests.import') }}">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16v-5"/><path d="M16 12l-4-4-4 4"/><path d="M21 12a9 9 0 0 1-18 0"/></svg>
        Import Guests
      </a>
      <button class="btn btn-primary" onclick="SEMCTS.toast('Guest','Add guest coming soon!','info')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
        Add Guest
      </button>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Category</th>
            <th>Contribution Class</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($guests as $guest)
          <tr>
            <td>
              <div class="row-person">
                <div class="avatar-sm">{{ substr($guest->name, 0, 2) }}</div>
                <div>
                  <div class="row-person-name">{{ $guest->name }}</div>
                </div>
              </div>
            </td>
            <td>{{ $guest->phone }}</td>
            <td>{{ $guest->email ?? '-' }}</td>
            <td><span class="badge badge-info">{{ $guest->category }}</span></td>
            <td>
              @if($guest->contributionClass)
                <span class="badge badge-gold">{{ $guest->contributionClass->name }}</span>
              @else
                -
              @endif
            </td>
            <td>
              <a href="#" class="card-action" onclick="SEMCTS.toast('Guest','Guest details coming soon!','info')">View →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
