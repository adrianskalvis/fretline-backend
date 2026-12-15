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
        // Livewire pagaidu augšupielādes limits (noklusējumā 12 MB) audio failiem.
        config(['livewire.temporary_file_upload.rules' => ['required', 'file', 'max:20480']]);
    }
}
