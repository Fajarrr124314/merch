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

// Hosting Setup Helper Route (using native symlink() to bypass exec() disabled functions)
Route::get('/setup-hosting', function() {
    try {
        // 1. Create necessary folders
        $folders = [
            storage_path('app/public/checklists'),
            storage_path('app/public/themes'),
            storage_path('app/public/submissions'),
            storage_path('framework/views'),
            storage_path('framework/sessions'),
            storage_path('framework/cache'),
        ];
        
        foreach ($folders as $folder) {
            if (!file_exists($folder)) {
                mkdir($folder, 0775, true);
            }
        }
        
        // 2. Remove existing storage link if broken or exists
        $link = public_path('storage');
        if (file_exists($link) || is_link($link)) {
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                if (is_link($link)) {
                    unlink($link);
                } else {
                    rmdir($link);
                }
            } else {
                unlink($link);
            }
        }
        
        // 3. Create fresh storage link using native PHP symlink (bypassing Artisan:call exec())
        $target = storage_path('app/public');
        if (function_exists('symlink')) {
            @symlink($target, $link);
        }
        
        return "Setup hosting berhasil! Direktori storage telah dibuat dan storage:link dihubungkan.";
    } catch (\Exception $e) {
        return "Terjadi kesalahan setup: " . $e->getMessage();
    }
});

// Transparent Storage Fallback Route
// If symlink() or storage:link fails due to hosting restrictions, this route serves files directly.
Route::get('storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    
    $file = file_get_contents($fullPath);
    $type = mime_content_type($fullPath);
    
    return response($file, 200)->header('Content-Type', $type);
})->where('path', '.*');
