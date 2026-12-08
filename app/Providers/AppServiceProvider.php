<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        // This makes sure it doesnt provide protection
        // against passing requests (???????????)
        Model::unguard();
        // Prevents bad access to model attributes and other stuff
        Model::shouldBeStrict();
        // Prevents N+1 (even when loading a relationship within loops wtf)
        Model::automaticallyEagerLoadRelationships();
    }
}
