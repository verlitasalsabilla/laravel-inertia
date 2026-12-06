<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /** Template dasar yang dipakai saat kunjungan Inertia pertama. */
    protected $rootView = 'app';

    /** Mengambil versi aset dari implementasi middleware Inertia induk. */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /** Menambahkan data pengguna terautentikasi ke props setiap halaman. */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
        ];
    }
}
