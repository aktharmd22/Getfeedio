@extends('layouts.dashboard')

@section('title','Admin Dashboard')
@section('page-title','Overview')

@section('content')
<div class="row g-3">
  <div class="col-12 col-md-6 col-xl-3">
    <div class="ft-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="ft-stat-label">Total Users</div>
          <div class="ft-stat-num">{{ $usersCount ?? 0 }}</div>
        </div>
        <div class="text-muted"><i class="bi bi-people" style="font-size:24px;"></i></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-xl-3">
    <div class="ft-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="ft-stat-label">Total Businesses</div>
          <div class="ft-stat-num">{{ $businessesCount ?? 0 }}</div>
        </div>
        <div class="text-muted"><i class="bi bi-building" style="font-size:24px;"></i></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-xl-3">
    <div class="ft-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="ft-stat-label">Total Questions</div>
          <div class="ft-stat-num">{{ $questionsCount ?? 0 }}</div>
        </div>
        <div class="text-muted"><i class="bi bi-card-text" style="font-size:24px;"></i></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-xl-3">
    <div class="ft-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="ft-stat-label">Total Responses</div>
          <div class="ft-stat-num">{{ $responsesCount ?? 0 }}</div>
        </div>
        <div class="text-muted"><i class="bi bi-chat-dots" style="font-size:24px;"></i></div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-12 col-lg-8">
    <div class="ft-card">
      <h6 class="mb-3">Recent Activity</h6>
      <div class="list-group">
        @forelse($recentActivity as $act)
          <div class="list-group-item">
            <div class="fw-bold small">{{ $act->title ?? 'Activity' }}</div>
            <div class="small text-muted">{{ $act->created_at->diffForHumans() }}</div>
          </div>
        @empty
          <div class="text-muted small">No recent activity</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="ft-card">
      <h6 class="mb-3">Quick Actions</h6>
      <div class="d-grid gap-2">
        <a href="{{ url('/admin/users/create') }}" class="btn btn-outline-primary">Create user</a>
        <a href="{{ url('/admin/businesses') }}" class="btn btn-primary">View businesses</a>
      </div>
    </div>
  </div>
</div>
@endsection
