<!DOCTYPE html>
<html>
<head>
    <title>{{ $question->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { 
            background: #f8f9fa;
            font-family: Inter, sans-serif;
        }
        .header-brand {
            text-align: center;
            padding: 20px;
        }
        .brand-logo {
            max-height: 70px;
        }
        .brand-title {
            font-size: 22px;
            font-weight: 600;
            margin-top: 5px;
        }
        .ft-btn {
            background: {{ $business->brand_color ?? '#0d6efd' }};
            border: none;
        }
    </style>
</head>
<body>

<div class="container my-5">

    {{-- Branding Section --}}
    <div class="header-brand">
        @if($business->logo_path)
            <img src="{{ asset('storage/'.$business->logo_path) }}" class="brand-logo">
        @endif
        <div class="brand-title">{{ $business->name }}</div>
        @if($business->welcome_message)
            <p class="text-muted">{{ $business->welcome_message }}</p>
        @endif
    </div>

    <div class="card shadow p-4">
        <h4 class="mb-3">{{ $question->title }}</h4>

        <form method="POST">
            @csrf

            @php
                $fields = $config['fields'] ?? null;
            @endphp

            {{-- Multi-question survey --}}
            @if($fields)
                @foreach($fields as $field)
                    <div class="mb-3">

                        <label class="form-label fw-semibold">{{ $field['label'] }}</label>

                        {{-- Short text --}}
                        @if($field['type'] === 'short_text')
                            <input type="text" class="form-control"
                                   name="{{ $field['id'] }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}">

                        {{-- Long text --}}
                        @elseif($field['type'] === 'long_text')
                            <textarea class="form-control" name="{{ $field['id'] }}" rows="3"
                                      placeholder="{{ $field['placeholder'] ?? '' }}"></textarea>

                        {{-- Rating --}}
                        @elseif($field['type'] === 'rating')
                            <select class="form-select" name="{{ $field['id'] }}">
                                @for($i=1; $i <= ($field['max'] ?? 5); $i++)
                                    <option value="{{ $i }}">{{ $i }} ★</option>
                                @endfor
                            </select>

                        {{-- Yes/No --}}
                        @elseif($field['type'] === 'yesno')
                            <div class="form-check">
                                <input type="radio" name="{{ $field['id'] }}" value="Yes" class="form-check-input">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="{{ $field['id'] }}" value="No" class="form-check-input">
                                <label class="form-check-label">No</label>
                            </div>

                        {{-- Single choice --}}
                        @elseif($field['type'] === 'single_choice')
                            <select class="form-select" name="{{ $field['id'] }}">
                                @foreach($field['options'] as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>

                        {{-- Checkboxes --}}
                        @elseif($field['type'] === 'checkboxes')
                            @foreach($field['options'] as $i => $o)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input"
                                           name="{{ $field['id'] }}[]"
                                           value="{{ $o }}">
                                    <label class="form-check-label">{{ $o }}</label>
                                </div>
                            @endforeach

                        {{-- NPS --}}
                        @elseif($field['type'] === 'nps')
                            <select class="form-select" name="{{ $field['id'] }}">
                                @for($i=0; $i<=10; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>

                        {{-- Divider --}}
                        @elseif($field['type'] === 'divider')
                            <hr>
                        @endif

                    </div>
                @endforeach

            {{-- Old one-question mode --}}
            @else
                <textarea name="response" class="form-control" rows="3" required></textarea>
            @endif

            <button class="btn ft-btn text-white px-4 mt-3">Submit</button>

        </form>
    </div>

</div>

</body>
</html>
