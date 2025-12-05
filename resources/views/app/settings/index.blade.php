@extends('layouts.dashboard')

@section('title','Settings')
@section('page-title','Business Settings')

@section('content')

@if(session('success'))
    <div class="alert alert-success small">{{ session('success') }}</div>
@endif

<div class="ft-card">

    <form method="POST" action="{{ route('business.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Business Name -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Business Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $business->name }}" required>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Category</label>
            <input type="text" name="category" class="form-control"
                   value="{{ $business->category }}" required>
        </div>

        <!-- Brand Color -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Brand Color (HEX)</label>

            <div class="input-group">
                <input type="color" 
                       id="colorPicker"
                       class="form-control form-control-color"
                       value="{{ $business->brand_color ?? '#0d6efd' }}"
                       style="max-width: 60px;">

                <input type="text"
                       id="brandColorInput"
                       name="brand_color"
                       class="form-control"
                       placeholder="#0d6efd"
                       value="{{ $business->brand_color }}">
            </div>

            <small class="text-muted">Example: #0d6efd</small>
        </div>

        <!-- Timezone -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Timezone</label>
            <select name="timezone" class="form-select" required>
                @foreach(timezone_identifiers_list() as $tz)
                    <option value="{{ $tz }}" 
                        {{ $business->timezone === $tz ? 'selected' : '' }}>
                        {{ $tz }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Logo Upload -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Business Logo</label>
            <input type="file" name="logo" class="form-control">

            @if($business->logo_path)
                <div class="mt-2">
                    <img src="{{ asset($business->logo_path) }}" 
                         style="height:70px; border-radius:8px; border:1px solid #eee;">
                </div>
            @endif
        </div>

        <button class="btn btn-primary mt-3">Save Settings</button>

    </form>

</div>


<!-- Color input sync script -->
<script>
    const picker = document.getElementById('colorPicker');
    const input  = document.getElementById('brandColorInput');

    picker.addEventListener('input', () => input.value = picker.value);
    input.addEventListener('input', () => picker.value = input.value);
</script>

@endsection
