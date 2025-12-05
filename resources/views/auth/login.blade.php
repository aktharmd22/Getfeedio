<x-guest-layout>
    <!-- Logo + Title -->
    <div class="text-center mb-4">
        <img src="{{ asset('Feedtrack logo.png') }}" 
             alt="Feedtrack logo.png" 
             class="img-fluid mb-3" 
             style="max-width: 220px; height:auto;">
        <h5 class="fw-semibold">Welcome Back</h5>
        <p class="text-muted small mb-0">Sign in to continue</p>
    </div>

    <!-- Session Message -->
    @if (session('status'))
        <div class="alert alert-success small py-2 mb-3 text-center">
            {{ session('status') }}
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-medium">Email Address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control form-control-sm"
                   placeholder="Enter your email"
                   required autofocus>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-medium">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control form-control-sm"
                   placeholder="Enter your password"
                   required>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="form-check">
                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                <label for="remember_me" class="form-check-label small text-muted">Remember me</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Submit -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-gradient fw-semibold text-white py-2">
                Sign In
            </button>
        </div>

        <!-- Sign Up -->
        <div class="text-center small mb-3">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">
                Sign up
            </a>
        </div>

        <!-- Divider -->
        <div class="position-relative my-3">
            <hr>
            <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">
                or continue with
            </span>
        </div>

        <!-- Google Login -->
        <div class="d-grid mb-3">
            <a href="{{ route('google.login') }}" 
               class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2 fw-semibold py-2">
                <img src="https://developers.google.com/identity/images/g-logo.png" 
                     alt="Google" 
                     style="width:20px; height:20px;">
                Google account
            </a>
        </div>
    </form>
</x-guest-layout>
