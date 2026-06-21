@extends('layouts.app-shell')

@section('title', 'Receipts — SEMCTS')

@section('breadcrumb', 'Receipts')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Payment Receipts</h1>
      <p class="page-sub">View and send payment receipts.</p>
    </div>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Guest</th>
            <th>Amount</th>
            <th>Payment Method</th>
            <th>Transaction ID</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $payment)
          <tr>
            <td>{{ $payment->contribution->guest->name }}</td>
            <td>TZS {{ number_format($payment->amount, 0, ',', '.') }}</td>
            <td>{{ $payment->payment_method }}</td>
            <td>{{ $payment->transaction_reference }}</td>
            <td>{{ $payment->created_at }}</td>
            <td>
              <a href="#" class="card-action" onclick="SEMCTS.toast('Receipt','Download receipt coming soon!','info')">Download →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
