@extends('layouts.dashboard')

@section('title','Responses')
@section('page-title','Responses Overview')

@section('content')

<h5 class="mb-3">Your Feedback Responses</h5>

<div class="ft-card p-0">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="small text-muted">
                <tr>
                    <th>Question</th>
                    <th>Responses</th>
                    <th width="120">View</th>
                </tr>
            </thead>
            <tbody>

            @forelse($questions as $q)
                <tr>
                    <td>{{ $q->title }}</td>
                    <td>{{ $q->responses_count }}</td>
                    <td>
                        <a href="{{ url('/app/responses/'.$q->id) }}" 
                           class="btn btn-sm btn-primary">
                            View
                        </a>
                    </td>
                                        <td>
                        <a href="{{ route('business.responses.view', $q->id) }}" class="btn btn-sm btn-outline-secondary">
                            View Responses
                        </a>
                    
                        <a href="{{ route('business.responses.analytics', $q->id) }}"
                           class="btn btn-sm btn-primary">
                            Analytics
                        </a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        No responses yet.
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
