@extends('layouts.dashboard')

@section('title', 'Setup Complete')
@section('page-title', 'All Set!')

@section('content')
<div class="container" style="max-width: 700px;">

    <div class="ft-card text-center">
        <h3 class="mb-3">🎉 Setup Complete!</h3>
        <p class="text-muted">
            Your business is ready. Start collecting feedback now.
        </p>

        <a href="{{ url('/app') }}" class="btn btn-success mt-3 w-100">
            Go to Dashboard
        </a>
    </div>

</div>
@endsection
