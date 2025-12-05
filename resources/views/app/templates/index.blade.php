@extends('layouts.dashboard')

@section('title','Templates')
@section('page-title','Templates')

@section('content')

<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('templates.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Create Template
        </a>
    </div>
</div>

<div class="row g-3">

    @forelse($templates as $tpl)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="ft-card h-100 d-flex flex-column justify-content-between">

                {{-- Template Info --}}
                <div>
                    <div class="fw-semibold fs-6">{{ $tpl->title }}</div>

                    <div class="small text-muted">
                        {{ $tpl->description ?: 'No description' }}
                    </div>

                    <div class="small mt-1 text-muted">
                        Type: {{ $tpl->type ?? 'Form' }}
                        <span class="ms-2">•</span>
                        {{ $tpl->business_id ? 'My Template' : 'Global Template' }}
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-3 d-grid gap-2">

                    {{-- Apply Template --}}
                    <form method="POST" action="{{ route('templates.apply', $tpl->id) }}">
                        @csrf
                        <button class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-check2-circle me-1"></i> Use Template
                        </button>
                    </form>

                    {{-- Edit Template (only business-owned) --}}
                    @if($tpl->business_id == auth()->user()->business->id)
                        <a href="{{ route('templates.edit', $tpl->id) }}"
                           class="btn btn-sm btn-secondary w-100">
                            <i class="bi bi-pencil-square me-1"></i> Edit Template
                        </a>

                        {{-- Delete Template --}}
                        <form method="POST" 
                              action="{{ route('templates.delete', $tpl->id) }}"
                              onsubmit="return confirm('Delete this template?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger w-100">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>
                    @endif

                </div>

            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="ft-card text-muted">No templates available.</div>
        </div>
    @endforelse

</div>

@endsection
