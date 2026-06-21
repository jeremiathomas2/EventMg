@extends('layouts.app-shell')

@section('title', 'SMS Tracking — SEMCTS')

@section('breadcrumb', 'SMS Tracking')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">SMS Delivery Tracking</h1>
      <p class="page-sub">Track the delivery status of your SMS.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Guest</th>
            <th>Type</th>
            <th>Status</th>
            <th>Sent At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($invitations as $inv)
          <tr>
            <td>{{ $inv->guest->name }}</td>
            <td>{{ ucfirst($inv->type) }}</td>
            <td>
              <span class="badge badge-{{ $inv->status === 'sent' ? 'success' : ($inv->status === 'delivered' ? 'info' : 'warn') }}">
                {{ ucfirst($inv->status) }}
              </span>
            </td>
            <td>{{ $inv->sent_at ?? '-' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
