@extends('layouts.dashboard')

@section('title', 'Business Setup - Step 1')
@section('page-title', 'Business Information')

@section('content')
<div class="container" style="max-width: 700px;">
    
    <div class="ft-card">
        <h4 class="mb-3">Step 1: Basic Business Information</h4>
        <p class="text-muted small mb-4">
            Tell us about your business so we can personalize your workspace.
        </p>

        <form action="{{ route('onboarding.step1.save') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Business Name</label>
                <input type="text" name="name" class="form-control" required />
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Business Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select category</option>
                    <option>Salon</option>
                    <option>Restaurant</option>
                    <option>Real Estate</option>
                    <option>Mechanic</option>
                    <option>Consultant</option>
                    <option>Doctor</option>
                    <option>Freelancer</option>
                    <option>Shop</option>
                    <option>Service Center</option>
                    <option>Others</option>
                </select>
            </div>

            <!-- Logo -->
            <div class="mb-3">
                <label class="form-label">Upload Logo (optional)</label>
                <input type="file" name="logo" class="form-control">
            </div>

            <button class="btn btn-primary w-100 mt-3">Continue</button>
        </form>

    </div>

</div>
@endsection
