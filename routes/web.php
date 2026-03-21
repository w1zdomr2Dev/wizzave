<?php
use App\Http\Controllers\CompletedController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SavingsLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// AUTH ROUTES — ibinibigay ng Breeze
require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('goals', GoalController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::post('/goals/{goal}/savings', [SavingsLogController::class, 'store'])
        ->name('goals.savings.store');

    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings');
    Route::patch('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');
    Route::get('/completed', [CompletedController::class, 'index'])
        ->name('completed');

});