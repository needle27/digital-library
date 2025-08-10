<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
        // Contoh suspend check (opsional)
        Auth::viaRequest('check-suspend', function () {
            $user = Auth::user();
            if ($user && $user->status === 'suspended') {
                Auth::logout();
                abort(403, 'Akun anda di-suspend, hubungi admin.');
            }
            return $user;
        });
    }
}
