<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Vite;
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
        Schema::defaultStringLength(191);
        Vite::prefetch(concurrency: 3);

        // Gates par rôle
        // admin : accès total
        Gate::define('admin', fn(User $user) => $user->role === 'admin');

        // moderator : admin + modérateur
        Gate::define('moderator', fn(User $user) => in_array($user->role, ['admin', 'moderator']));

        // vendor : admin + vendeur
        Gate::define('vendor', fn(User $user) => in_array($user->role, ['admin', 'vendor']));

        // manage-users : admin + modérateur peuvent gérer les utilisateurs
        Gate::define('manage-users', fn(User $user) => in_array($user->role, ['admin', 'moderator']));

        // manage-products : admin + vendeur peuvent gérer les produits
        Gate::define('manage-products', fn(User $user) => in_array($user->role, ['admin', 'vendor']));
    }
}
