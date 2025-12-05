@extends('layouts.dashboard')

@section('title','Responses')
@section('page-title', $question->title)

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">{{ $question->title }}</h5>
    <a href="{{ url('/app/responses') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="ft-card p-0">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="small text-muted">
                <tr>
                    <th>#</th>
                    <th>Response</th>
                    <th width="180">Date</th>
                </tr>
            </thead>
            <tbody>

            @forelse($responses as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->value }}</td>
                    <td>{{ $r->created_at->format('M d, Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        No responses for this question yet.
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
