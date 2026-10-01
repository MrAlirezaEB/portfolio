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
        // Livewire's temporary uploads default to 12 MB; podcast audio needs more (matches docker/php-uploads.ini).
        config(['livewire.temporary_file_upload.rules' => ['required', 'file', 'max:102400']]);
    }
}
