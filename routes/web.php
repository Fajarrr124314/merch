<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ChecklistController;

// Guest Routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login-bypass', [AuthController::class, 'loginBypass'])->name('login.bypass');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Theme Management
    Route::resource('themes', ThemeController::class)->except(['show']);
    Route::post('/themes/{theme}/quick-update-banner', [ThemeController::class, 'quickUpdateBanner'])->name('themes.quick-update-banner');
    
    // Schedule Planner Routes
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/{theme}/update-dates', [ScheduleController::class, 'updateDates'])->name('schedules.update-dates');
    
    // Checklist VM Routes
    Route::get('/checklists', [ChecklistController::class, 'index'])->name('checklists.index');
    Route::post('/checklists/templates', [ChecklistController::class, 'storeTemplate'])->name('checklists.templates.store');
    Route::delete('/checklists/templates/{template}', [ChecklistController::class, 'destroyTemplate'])->name('checklists.templates.destroy');
    Route::post('/checklists/submit', [ChecklistController::class, 'submitChecklist'])->name('checklists.submit');

    // Branch Store Management
    Route::post('/branches', [DashboardController::class, 'storeBranch'])->name('branches.store');
    Route::put('/branches/{user}', [DashboardController::class, 'updateBranch'])->name('branches.update');
    Route::delete('/branches/{user}', [DashboardController::class, 'destroyBranch'])->name('branches.destroy');
    
    // Store Submission Routes
    Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::post('/submissions/{submission}/review', [SubmissionController::class, 'review'])->name('submissions.review');
});
