<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('manager', fn (User $user) => $user->hasRoleAtLeast(User::ROLE_MANAGER));
        Gate::define('admin', fn (User $user) => $user->hasRoleAtLeast(User::ROLE_ADMIN));
    }
}
