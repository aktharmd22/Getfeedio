@extends('layouts.dashboard')

@section('title', 'Responses')
@section('page-title', $question->title)

@section('content')

<div class="ft-card mb-3">
    <h5 class="mb-0">{{ $question->title }}</h5>
    <small class="text-muted">{{ $responses->count() }} responses</small>
</div>

<div class="ft-card">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Response</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
            @foreach($responses as $i => $r)
                @php
                    $data = json_decode($r->value, true);
                @endphp

                <tr>
                    <td class="text-muted">{{ $i+1 }}</td>

                    <td>
                        @foreach($data as $field)
                            <div class="mb-2">
                                <strong>{{ $field['label'] }}:</strong>

                                @if($field['type'] === 'rating')
                                    {{-- rating stars --}}
                                    <span>
                                        {{ str_repeat('★', $field['value']) }}
                                        {{ str_repeat('☆', (5 - $field['value'])) }}
                                    </span>

                                @elseif($field['type'] === 'nps')
                                    {{ $field['value'] }}/10

                                @elseif($field['type'] === 'checkboxes')
                                    {{ implode(', ', $field['value']) }}

                                @else
                                    {{ $field['value'] }}
                                @endif
                            </div>
                        @endforeach
                    </td>

                    <td>{{ $r->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
