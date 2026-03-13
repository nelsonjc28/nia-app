<?php

namespace App\Providers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Observers\ChapterObserver;
use App\Observers\LessonObserver;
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
        // Register model observers
        Chapter::observe(ChapterObserver::class);
        Lesson::observe(LessonObserver::class);

        // Helper para vistas: URL de archivo en Storage (sin hacer el bucket público)
        if (!function_exists('storage_file_url')) {
            function storage_file_url(string $path): string
            {
                return route('storage.file', ['path' => ltrim($path, '/')]);
            }
        }
    }
}
