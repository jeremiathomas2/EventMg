@extends('layouts.app-shell')

@section('title', 'Contribution Tracking — SEMCTS')

@section('breadcrumb', 'Contribution Tracking')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Contribution Tracking</h1>
      <p class="page-sub">Track contributions and payments in real-time.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Guest</th>
            <th>Class</th>
            <th>Expected</th>
            <th>Paid</th>
            <th>Status</th>
            <th>Deadline</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contributions as $contribution)
          <tr>
            <td>
              <div class="row-person">
                <div class="avatar-sm">{{ substr($contribution->guest->name, 0, 2) }}</div>
                <div>
                  <div class="row-person-name">{{ $contribution->guest->name }}</div>
                </div>
              </div>
            </td>
            <td><span class="badge badge-gold">{{ $contribution->contributionClass->name }}</span></td>
            <td>TZS {{ number_format($contribution->expected_amount, 0, ',', '.') }}</td>
            <td>TZS {{ number_format($contribution->paid_amount, 0, ',', '.') }}</td>
            <td>
              <span class="badge badge-{{ $contribution->status === 'completed' ? 'success' : ($contribution->status === 'partial' ? 'warn' : 'info') }}">
                {{ ucfirst($contribution->status) }}
              </span>
            </td>
            <td>{{ $contribution->deadline ?? '-' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
