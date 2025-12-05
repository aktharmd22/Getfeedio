<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessDashboardController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TemplateController;

Route::middleware(['auth', 'business', 'onboarded'])
    ->prefix('app')
    ->group(function () {

        // Dashboard
        Route::get('/', [BusinessDashboardController::class, 'index'])
            ->name('business.dashboard');

        // Questions
        Route::get('/questions', [QuestionController::class, 'index'])
            ->name('business.questions');

        Route::get('/questions/create', [QuestionController::class, 'create'])
            ->name('business.questions.create');

        Route::post('/questions/create', [QuestionController::class, 'store'])
            ->name('business.questions.store');

        Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])
            ->name('business.questions.edit');

        Route::post('/questions/{id}/update', [QuestionController::class, 'update'])
            ->name('business.questions.update');

        Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])
            ->name('business.questions.delete');

        // Responses
        Route::get('/responses', [ResponseController::class, 'index'])
            ->name('business.responses');

        Route::get('/responses/{question_id}', [ResponseController::class, 'show'])
            ->name('business.responses.view');

        Route::get('/responses/{question_id}/analytics', [ResponseController::class, 'analytics'])
            ->name('business.responses.analytics');


        // Settings (CORRECTED — remove /app/)
        Route::get('/settings', [SettingsController::class, 'index'])
            ->name('business.settings');

        Route::post('/settings', [SettingsController::class, 'update'])
            ->name('business.settings.update');


        // Templates (CORRECTED — remove /app/)
        Route::get('/templates', [TemplateController::class, 'index'])
            ->name('templates.index');

        Route::get('/templates/create', [TemplateController::class, 'create'])
            ->name('templates.create');

        Route::post('/templates', [TemplateController::class, 'store'])
            ->name('templates.store');

        Route::get('/templates/{id}', [TemplateController::class, 'show'])
            ->name('templates.show');

        Route::post('/templates/{id}/apply', [TemplateController::class, 'apply'])
            ->name('templates.apply');

        Route::post('/templates/save-from-question', [TemplateController::class, 'storeFromQuestion'])
            ->name('templates.save_from_question');
            
        Route::get('/templates/{id}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/templates/{id}/update', [TemplateController::class, 'update'])
            ->name('templates.update');

         
        Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])
        ->name('templates.delete');




});
