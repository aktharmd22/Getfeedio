<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;

Route::middleware(['auth', 'superadmin'])->group(function () {

    // Superadmin Dashboard
    Route::get('/admin', [AdminDashboardController::class, 'index'])
         ->name('admin.dashboard');

    // --- Future Admin Routes (add here) ---
    // Route::get('/admin/users', ...);
    // Route::get('/admin/businesses', ...);
    // Route::get('/admin/settings', ...);

});
