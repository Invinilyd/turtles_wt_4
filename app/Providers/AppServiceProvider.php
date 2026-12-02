<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Turtle;
use Illuminate\Support\Facades\Gate;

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
        // Проверка прав владельца или администратора
        Gate::define('modify-object', function (User $user, Turtle $turtle) {
            return $user->id === $turtle->user_id || $user->is_admin;
        });

        // Проверка прав администратора
        Gate::define('admin-only', function (User $user) {
            return $user->is_admin;
});
    }
}
