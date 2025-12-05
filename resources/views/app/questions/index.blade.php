@extends('layouts.dashboard')

@section('title','Your Questions')
@section('page-title','Questions')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Questions ({{ $questionsCount }})</h5>
    <a href="{{ route('business.questions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> New Question
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success small">{{ session('success') }}</div>
@endif

<div class="ft-card p-0">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="small text-muted">
                <tr>
                    <th>Title</th>
                    <th>Responses</th>
                    <th>Public Link</th>
                    <th width="140">Actions</th>
                </tr>
            </thead>
            <tbody>

            @forelse($questions as $q)
                <tr>
                    <td>{{ $q->title }}</td>

                    <td>{{ $q->responses_count }}</td>

                    <td>
                        <a href="{{ url('/f/'.$q->slug) }}" 
                           target="_blank" class="small">
                           View
                        </a>
                    </td>

                    <td class="d-flex gap-2">

                        <a href="{{ route('business.questions.edit', $q->id) }}" 
                           class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>

                        <form action="{{ route('business.questions.delete', $q->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Delete this question?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No questions yet. Create your first!
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
