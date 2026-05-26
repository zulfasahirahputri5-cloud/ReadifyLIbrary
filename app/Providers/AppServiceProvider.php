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
        // Hapus atau ganti bind 'path.home' yang lama dengan logika yang lebih fleksibel
        $this->app->bind('path.home', function () {
            if (Auth::check()) {
                $role = Auth::user()->role;
                
                // Gunakan switch atau if yang lebih ketat
                if ($role === 'admin') {
                    return '/admin/dashboard'; // Pakai path langsung lebih aman di sini
                } 
                
                if ($role === 'petugas') {
                    return '/admin/dashboard'; // Karena petugas pakai index yang sama di AdminController
                }

                return '/dashboard'; // Default untuk user biasa
            }
            
            return '/login'; // Jika tidak login, arahkan ke login saja, jangan ke homelogin yang membingungkan
        });
    }
}