<?php

namespace App\Providers;

use App\Models\CarModel;
use App\Models\MasterUser;
use App\Policies\CarModelPolicy;
use App\Policies\MasterUserPolicy;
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
        Gate::policy(MasterUser::class, MasterUserPolicy::class);
        Gate::policy(CarModel::class, CarModelPolicy::class);
    }
}
