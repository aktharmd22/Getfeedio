<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Http\Controllers\PublicQuestionController;


// ---------------------------------------------------
// Public Home Page
// ---------------------------------------------------
Route::get('/', function () {
    return view('welcome');
});

// ---------------------------------------------------
// Laravel default dashboard -> replaced with role logic
// ---------------------------------------------------
Route::get('/dashboard', function () {

    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

    return $user->role === 'superadmin'
        ? redirect('/admin')
        : redirect('/app');

})->middleware(['auth'])->name('dashboard');


// ---------------------------------------------------
// Safe GET logout fallback
// ---------------------------------------------------
Route::get('/logout', function () {

    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    return redirect('/');

})->name('logout.get');


// ---------------------------------------------------
// Profile (Breeze)
// ---------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ---------------------------------------------------
// Public Question Pages (SEO)
// ---------------------------------------------------
Route::get('/f/{slug}', [PublicQuestionController::class, 'show'])->name('public.question');
Route::post('/f/{slug}', [PublicQuestionController::class, 'submit'])->name('public.question.submit');


// ---------------------------------------------------
// Google Login
// ---------------------------------------------------
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {

    // Hostinger needs stateless()
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::firstOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'password' => bcrypt(Str::random(16)),
            'role' => 'business'
        ]
    );

    Auth::login($user);

    return $user->role === 'superadmin'
        ? redirect('/admin')
        : redirect('/app');

});

// ---------------------------------------------------
// Breeze Auth routes
// ---------------------------------------------------
require __DIR__.'/auth.php';
