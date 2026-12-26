<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registrasi service tambahan dapat ditempatkan di sini.
    }

    public function boot(): void
    {
        // Gunakan pagination Bootstrap agar konsisten dengan template admin.
        Paginator::useBootstrapFive();
    }
}
