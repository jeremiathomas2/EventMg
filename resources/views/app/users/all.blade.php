@extends('layouts.app-shell')

@section('title', 'All Users — SEMCTS')

@section('breadcrumb', 'All Users')

@section('content')
<div class="page-section active">
  <div class="page-head">
    <div>
      <h1 class="page-title h-display">All Users</h1>
      <p class="page-sub">Manage system users and their roles.</p>
    </div>
    <button class="btn btn-primary" onclick="SEMCTS.toast('User','Add user coming soon!','info')">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
      Add User
    </button>
  </div>

  <div class="card card-hover-lift">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td>
              <div class="row-person">
                <div class="avatar-sm">{{ substr($user->name, 0, 2) }}</div>
                <div>
                  <div class="row-person-name">{{ $user->name }}</div>
                </div>
              </div>
            </td>
            <td>{{ $user->email }}</td>
            <td>
              <span class="badge badge-info">{{ ucfirst($user->role) }}</span>
            </td>
            <td>
              <a href="#" class="card-action" onclick="SEMCTS.toast('User','User details coming soon!','info')">Edit →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
