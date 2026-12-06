<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Mendaftarkan layanan aplikasi ke dalam container. */
    public function register(): void
    {
        //
    }

    /** Menyiapkan prefetch aset agar navigasi halaman lebih responsif. */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
