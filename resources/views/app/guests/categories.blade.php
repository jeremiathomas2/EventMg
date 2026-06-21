@extends('layouts.app-shell')

@section('title', 'Guest Categories — SEMCTS')

@section('breadcrumb', 'Guest Categories')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">Guest Categories</h1>
      <p class="page-sub">Organize guests into categories.</p>
    </div>
    <button class="btn btn-primary" onclick="SEMCTS.toast('Category','Add category coming soon!','info')">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
      Add Category
    </button>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Category Name</th>
            <th>Guest Count</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @php
            $categories = ['Family', 'Friends', 'Sponsors', 'VIP Guests', 'Committee Members', 'Contributors'];
          @endphp
          @foreach($categories as $cat)
          <tr>
            <td><span class="badge badge-info">{{ $cat }}</span></td>
            <td>{{ rand(10, 100) }}</td>
            <td>
              <a href="#" class="card-action" onclick="SEMCTS.toast('Category','Edit category coming soon!','info')">Edit →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
