<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if (str_contains(request()->url(), 'ngrok-free.app')) {
            \URL::forceScheme('https');
        }
        // [BARU] Deteksi HTTPS lebih kuat agar CSS/JS/Gambar terbaca dengan benar di hosting
        // if (isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
        //     isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
        //     URL::forceScheme('https');
        // }

        // Bagikan jumlah notifikasi yang belum dibaca ke semua view
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $unreadNotificationsCount = \App\Models\Notifikasi::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->count();

                // [BARU] Cari notifikasi tugas baru yang belum pernah muncul alert-nya
                $newAssignment = \App\Models\Notifikasi::where('user_id', auth()->id())
                    ->where('type', 'assignment')
                    ->where('is_alerted', false)
                    ->first();

                $view->with([
                    'unreadNotificationsCount' => $unreadNotificationsCount,
                    'newAssignment' => $newAssignment
                ]);
            }
        });
    }
}
