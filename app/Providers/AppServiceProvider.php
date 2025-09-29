<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // أضف هذا السطر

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
        // أضف هذا الكود هنا - تعريف الـ Gates للـ roles
        Gate::define('isAdmin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('isEmployer', function ($user) {
            return $user->role === 'employer';
        });

        Gate::define('isCandidate', function ($user) {
            return $user->role === 'candidate';
        });
    }
}