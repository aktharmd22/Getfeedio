@extends('layouts.dashboard')

@section('title','Dashboard')
@section('page-title','Your Dashboard')

@section('content')

<!-- Stats Row -->
<div class="row g-3">
    <div class="col-12 col-md-6 col-xl-4">
        <div class="ft-card">
            <div class="ft-stat-label">Your Questions</div>
            <div class="ft-stat-num">{{ $questionsCount ?? 0 }}</div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="ft-card">
            <div class="ft-stat-label">Total Responses</div>
            <div class="ft-stat-num">{{ $responsesCount ?? 0 }}</div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="ft-card">
            <div class="ft-stat-label">Active Links</div>
            <div class="ft-stat-num">{{ $activeLinks ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- Questions List -->
<div class="row mt-4">
    <div class="col-12">
        <div class="ft-card">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-semibold">Your Questions</h6>
                <a href="{{ url('/app/questions/create') }}" class="btn btn-sm btn-primary">
                    + Create Question
                </a>
            </div>

            @if($questions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr class="small text-muted">
                                <th>Title</th>
                                <th>Type</th>
                                <th>Responses</th>
                                <th>Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $q)
                                <tr>
                                    <td>{{ $q->title }}</td>
                                    <td>{{ $q->type }}</td>
                                    <td>{{ $q->responses_count ?? 0 }}</td>
                                    <td>
                                        <a href="{{ url('/q/'.$q->share_code) }}" 
                                           target="_blank" 
                                           class="small text-primary text-decoration-none">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076508.png"
                         width="120"
                         class="mb-3 opacity-75"
                         alt="No questions">

                    <h5 class="fw-semibold">No questions yet</h5>
                    <p class="text-muted small mb-3">
                        Start by creating your first feedback link and collect responses instantly.
                    </p>

                    <a href="{{ url('/app/questions/create') }}" class="btn btn-primary px-4">
                        + Create Question
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
