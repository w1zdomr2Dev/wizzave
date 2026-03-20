<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SavingsLogController;
use Illuminate\Support\Facades\Route;

// =============================================
// PUBLIC ROUTES
// =============================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// =============================================
// PROTECTED ROUTES
// =============================================

Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // GOALS
    Route::resource('goals', GoalController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // SAVINGS LOGS — nested under goals
    // URL: POST /goals/{goal}/savings
    Route::post('/goals/{goal}/savings', [SavingsLogController::class, 'store'])
        ->name('goals.savings.store');

    // ANALYTICS
    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // SETTINGS
    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings');
    Route::patch('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');

});