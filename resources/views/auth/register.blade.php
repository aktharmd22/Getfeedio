<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-4">
        <img src="{{ asset('Feedtrack logo.png') }}" 
             alt="ClientHQ Logo" 
             class="img-fluid mb-3" 
             style="max-width: 220px; height:auto;">
        <h5 class="fw-bold mt-2 mb-1">Create your account</h5>
        <p class="text-muted small mb-0">Start organizing clients with ClientHQ 2.0</p>
    </div>

    <!-- Google Sign-Up -->
    <div class="mb-4">
        <a href="{{ route('google.login') }}" 
           class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 fw-semibold py-2">
            <img src="https://developers.google.com/identity/images/g-logo.png" 
                 alt="Google" 
                 style="width:20px; height:20px;">
            Sign up with Google
        </a>

        <div class="position-relative my-3">
            <hr>
            <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">
                or continue with email
            </span>
        </div>
    </div>

    <!-- Email Sign-Up Form -->
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Full Name -->
        <div class="mb-3">
            <label for="name" class="form-label small fw-medium">Full Name</label>
            <input id="name" type="text" name="name" 
                   class="form-control form-control-sm" 
                   value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-medium">Email address</label>
            <input id="email" type="email" name="email" 
                   class="form-control form-control-sm" 
                   value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-medium">Password</label>
            <input id="password" type="password" name="password" 
                   class="form-control form-control-sm" required autocomplete="new-password">
            <small class="text-muted">Use 8+ characters, including a number & symbol.</small>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label small fw-medium">Confirm Password</label>
            <input id="password_confirmation" type="password" 
                   name="password_confirmation" 
                   class="form-control form-control-sm" required autocomplete="new-password">
            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Terms -->
        <div class="form-check mb-3">
            <input id="terms" type="checkbox" class="form-check-input" required>
            <label for="terms" class="form-check-label small text-muted">
                I agree to the 
                <a href="#" class="text-primary text-decoration-none">Terms</a> and 
                <a href="#" class="text-primary text-decoration-none">Privacy Policy</a>.
            </label>
        </div>

        <!-- Submit Button -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-gradient fw-semibold text-white py-2">
                Create account
            </button>
        </div>

        <!-- Already Registered -->
        <div class="text-center small">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">
                Sign in
            </a>
        </div>
    </form>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'DM Sans', sans-serif !important;
        }
        .btn-gradient {
            background: linear-gradient(90deg, #6f42c1 0%, #0d6efd 100%);
            border: none;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(90deg, #0d6efd 0%, #6f42c1 100%);
            transform: scale(1.02);
            color: #fff;
        }
        .form-control-sm {
            font-size: 14px;
        }
        @media (max-width: 576px) {
            .btn-gradient {
                font-size: 14px;
            }
            .card-body {
                padding: 1.5rem !important;
            }
            img[alt="ClientHQ Logo"] {
                max-width: 160px !important;
            }
        }
    </style>
</x-guest-layout>
