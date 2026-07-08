<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // WAJIB DI-IMPORT
use App\Models\User; // WAJIB DI-IMPORT

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mendefinisikan aturan Gate bernama 'isAdmin'
        // Gate otomatis mengekstrak data User yang sedang login ke variabel $user
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
            // Mengembalikan nilai TRUE jika role-nya admin, FALSE jika bukan.
        });
       
        Gate::define('isPustakawan', function (User $user) {
        return $user->role === 'pustakawan';
    });
    }
}