<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Alert;
use App\Policies\AlertPolicy;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Alert::class => AlertPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register policies
        Gate::policy(Alert::class, AlertPolicy::class);

        // Paginator use custom view
        \Illuminate\Pagination\Paginator::defaultView('components.pagination');

        // Set default string length for older MySQL
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);
    }
}
