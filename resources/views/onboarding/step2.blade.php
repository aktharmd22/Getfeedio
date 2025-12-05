@extends('layouts.dashboard')

@section('title', 'Business Setup - Step 2')
@section('page-title', 'Branding')

@section('content')
<div class="container" style="max-width: 700px;">

    <div class="ft-card">
        <h4 class="mb-3">Step 2: Branding</h4>
        <p class="text-muted small mb-4">
            Customize your feedback page appearance.
        </p>

        <form action="{{ route('onboarding.step2.save') }}" method="POST">
            @csrf

            <!-- Brand Color -->
            <div class="mb-3">
                <label class="form-label">Brand Color (optional)</label>
                <input type="color" name="brand_color" class="form-control form-control-color">
            </div>

            <!-- Welcome Message -->
            <div class="mb-3">
                <label class="form-label">Welcome Message (optional)</label>
                <textarea name="welcome_message" class="form-control" rows="3" placeholder="Welcome! Please take a moment to share your feedback."></textarea>
            </div>

            <!-- Thank You Message -->
            <div class="mb-3">
                <label class="form-label">Thank You Message (optional)</label>
                <textarea name="thank_you_message" class="form-control" rows="3" placeholder="Thank you for your feedback!"></textarea>
            </div>

            <button class="btn btn-primary w-100 mt-3">Continue</button>
        </form>
    </div>

</div>
@endsection
