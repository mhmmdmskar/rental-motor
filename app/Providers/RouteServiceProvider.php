<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Default redirect setelah login kalau nggak pakai role.
     */
    public const HOME = '/dashboard';

    /**
     * Custom redirect berdasarkan role user.
     */
    public static function redirectByRole(): string
    {
        $user = auth()->user();

        if (!$user) {
            return '/login';
        }

        return match ($user->role) {
            'pemilik' => '/owner/dashboard',
            'penyewa' => '/penyewa/dashboard',
            'admin'   => '/admin/dashboard',
            default   => self::HOME,
        };
    }

    public function boot(): void
    {
        // kosong pun nggak apa², Laravel 11/12 auto handle routing
    }
}