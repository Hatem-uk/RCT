<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => \App\Policies\UserPolicy::class, // Only User model
    ];

    /**
     * Register any authentication/authorization services.
     */
    public function boot(): void
    {
        // Disable policy auto-discovery for all models
        Gate::guessPolicyNamesUsing(function ($modelClass) {
            return null; // Disable auto-discovery
        });

        $this->registerPolicies();

        // Restrict super admin check to User model only
        Gate::before(function ($user, $ability) {
            if ($user instanceof User && $user->isSuperAdmin()) {
                return true;
            }
        });
    }
}
