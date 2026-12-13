<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai markup Bootstrap 5
        Paginator::useBootstrapFive();

        // Format tanggal bahasa Indonesia, contoh: 7 Nov 2026
        Carbon::setLocale(config('app.locale'));
    }
}
