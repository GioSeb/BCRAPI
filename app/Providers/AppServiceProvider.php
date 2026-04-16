<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User; // Import the User model
use App\Models\Role;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        {
            $this->app->bind('path.public', function() {
            return base_path('../public_html');
            });
        }
    }

    public function boot(): void
    {
    if($this->app->environment('production')) {
        URL::forceScheme('https');
        }
    }

    /**
     * Bootstrap any application services.
     */

}
