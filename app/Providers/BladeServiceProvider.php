<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // admin
        Blade::if('admin', fn() => request()->user()->isAdmin());

        // property owner
        Blade::if('owner', fn() => request()->user()->isOwner());

        // property manager
        Blade::if('manager', fn() => request()->user()->isManager());

        // property user/staff
        Blade::if('user', fn() => request()->user()->isUser());

        // property tenant
        Blade::if('tenant', fn() => request()->user()->isTenant());
    }
}
