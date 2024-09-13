<?php

namespace App\Providers;

use App\Models\PersonalAccessToken;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends AuthServiceProvider
{
    public function register(): void
    {
        //
    }
    
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        $this->registerPolicies();

        Gate::define('manage', function ($user) {
            return in_array($user->role, ['admin-editor', 'admin-journalist']);
        });
    }
}
