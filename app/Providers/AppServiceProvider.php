<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!function_exists('picture_url')) {
            function picture_url(?string $path): string {
                if (empty($path)) {
                    return '';
                }
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }
                $cleanPath = preg_replace('#^(storage/|public/)+#i', '', $path);
                if (str_starts_with($cleanPath, 'demo/') || str_starts_with($cleanPath, 'css/') || str_starts_with($cleanPath, 'images/') || str_starts_with($cleanPath, 'js/')) {
                    return asset($cleanPath);
                }
                return asset('storage/' . $cleanPath);
            }
        }
    }
}

