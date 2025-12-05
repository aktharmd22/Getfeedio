<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OnboardingController;

/*
|--------------------------------------------------------------------------
| Onboarding Routes (Business Setup)
|--------------------------------------------------------------------------
| Shown only to business users who have no business or missing category.
| No 'onboarded' middleware here — user is still onboarding.
| Must be protected by auth + business middleware.
*/

Route::middleware(['auth', 'business'])
    ->prefix('app/onboarding')
    ->group(function () {

        // Step 1 (business info)
        Route::get('/', [OnboardingController::class, 'step1'])->name('onboarding.step1');
        Route::post('/', [OnboardingController::class, 'storeStep1'])->name('onboarding.step1.save');

        // Step 2 (branding)
        Route::get('/branding', [OnboardingController::class, 'step2'])->name('onboarding.step2');
        Route::post('/branding', [OnboardingController::class, 'storeStep2'])->name('onboarding.step2.save');

        // Finish
        Route::get('/finish', [OnboardingController::class, 'finish'])->name('onboarding.finish');
    });
