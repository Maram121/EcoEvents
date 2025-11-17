<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Registration;
use App\Policies\RegistrationPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Registration::class => RegistrationPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates based on user role
        Gate::define('admin-access', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('organizer-access', function ($user) {
            return $user->isOrganizer() || $user->isAdmin();
        });

        Gate::define('participant-access', function ($user) {
            return $user->isParticipant() || $user->isOrganizer() || $user->isAdmin();
        });

        Gate::define('user-access', function ($user) {
            return true;
        });
    }


     

}