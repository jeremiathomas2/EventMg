@extends('layouts.app-shell')

@section('title', 'RSVP Tracker — SEMCTS')

@section('breadcrumb', 'RSVP Tracker')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">RSVP Tracker</h1>
      <p class="page-sub">Track guest attendance confirmations.</p>
    </div>
  </div>

  <div class="section-grid">
    <div class="card card-hover-lift">
      <div class="card-head">
        <div class="card-title h-display">RSVP Overview</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:14px;">
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Confirmed</span><span style="font-weight:700;color:var(--success);">{{ $attendances->where('rsvp_status', 'accepted')->count() }}</span></div>
          <div class="progress-bar"><div class="progress-bar-fill" style="width:62%;background:linear-gradient(90deg,var(--success),#6FAE8A);"></div></div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Pending</span><span style="font-weight:700;color:var(--warn);">{{ $attendances->where('rsvp_status', 'pending')->count() }}</span></div>
          <div class="progress-bar"><div class="progress-bar-fill" style="width:25%;background:linear-gradient(90deg,var(--warn),#E0B14A);"></div></div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;"><span style="color:var(--text-secondary);">Declined</span><span style="font-weight:700;color:var(--danger);">{{ $attendances->where('rsvp_status', 'declined')->count() }}</span></div>
          <div class="progress-bar"><div class="progress-bar-fill" style="width:13%;background:linear-gradient(90deg,var(--danger),#D17C6D);"></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card card-hover-lift" style="margin-top:var(--space-5);">
    <div class="card-head">
      <div class="card-title h-display">Guest RSVP Details</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Guest</th>
            <th>Phone</th>
            <th>Category</th>
            <th>RSVP Status</th>
            <th>Responded At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($attendances as $attendance)
          <tr>
            <td>
              <div class="row-person">
                <div class="avatar-sm">{{ substr($attendance->guest->name, 0, 2) }}</div>
                <div>
                  <div class="row-person-name">{{ $attendance->guest->name }}</div>
                </div>
              </div>
            </td>
            <td>{{ $attendance->guest->phone }}</td>
            <td>{{ $attendance->guest->category }}</td>
            <td>
              <span class="badge badge-{{ $attendance->rsvp_status === 'accepted' ? 'success' : ($attendance->rsvp_status === 'declined' ? 'danger' : 'warn') }}">
                {{ ucfirst($attendance->rsvp_status) }}
              </span>
            </td>
            <td>{{ $attendance->responded_at ?? '-' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
