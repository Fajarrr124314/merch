<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\VmPropController;
use App\Http\Controllers\HelpController;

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
    
    // Theme Archive & Historical Reports
    Route::get('/archives', [\App\Http\Controllers\ArchiveController::class, 'index'])->name('archives.index');
    Route::get('/archives/{theme}', [\App\Http\Controllers\ArchiveController::class, 'show'])->name('archives.show');
    Route::get('/archives/{theme}/export-csv', [\App\Http\Controllers\ArchiveController::class, 'exportCsv'])->name('archives.export-csv');
    Route::get('/archives/{theme}/print', [\App\Http\Controllers\ArchiveController::class, 'printReport'])->name('archives.print');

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

    // VM Props & Fixtures Inventory Routes
    Route::get('/props', [VmPropController::class, 'index'])->name('props.index');
    Route::post('/props', [VmPropController::class, 'store'])->name('props.store');
    Route::put('/props/{prop}', [VmPropController::class, 'update'])->name('props.update');
    Route::delete('/props/{prop}', [VmPropController::class, 'destroy'])->name('props.destroy');
    Route::post('/props/inventory', [VmPropController::class, 'updateInventory'])->name('props.inventory.update');

    // Pusat Bantuan & FAQ Support Route
    Route::get('/help', [HelpController::class, 'index'])->name('help.index');
});

// Hosting Setup Helper Route (using native symlink() to bypass exec() disabled functions)
Route::get('/setup-hosting', function() {
    try {
        // 1. Create necessary folders
        $folders = [
            storage_path('app/public/checklists'),
            storage_path('app/public/guidelines'),
            storage_path('app/public/themes'),
            storage_path('app/public/submissions'),
            storage_path('framework/views'),
            storage_path('framework/sessions'),
            storage_path('framework/cache'),
            storage_path('framework/cache/data'),
            base_path('bootstrap/cache'),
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
                    @unlink($link);
                } else {
                    @rmdir($link);
                }
            } else {
                @unlink($link);
            }
        }
        
        // 3. Create fresh storage link using native PHP symlink
        $target = storage_path('app/public');
        $linked = false;
        if (function_exists('symlink')) {
            $linked = @symlink($target, $link);
        }
        
        return "Setup hosting berhasil! Direktori storage telah disiapkan" . ($linked ? " dan link symbolic berhasil dibuat." : " (menggunakan fallback route otomatis untuk penyajian file foto).");
    } catch (\Exception $e) {
        return "Terjadi kesalahan setup: " . $e->getMessage();
    }
});

// Transparent Storage Fallback Route
// Serves files directly if storage:link fails or if redundant 'storage/' prefixes exist
Route::get('storage/{path}', function ($path) {
    $cleanPath = preg_replace('#^(storage/|public/)+#i', '', $path);

    // 1. Check storage/app/public/
    $fullPath = storage_path('app/public/' . $cleanPath);
    if (file_exists($fullPath) && is_file($fullPath)) {
        return response()->file($fullPath);
    }

    // 2. Check public/ (e.g. demo images)
    $publicPath = public_path($cleanPath);
    if (file_exists($publicPath) && is_file($publicPath)) {
        return response()->file($publicPath);
    }

    // 3. Check storage/app/
    $rawStoragePath = storage_path('app/' . $cleanPath);
    if (file_exists($rawStoragePath) && is_file($rawStoragePath)) {
        return response()->file($rawStoragePath);
    }

    return response('File foto tidak ditemukan di lokasi server: ' . $path, 404);
})->where('path', '.*');

