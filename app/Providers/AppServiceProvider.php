<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
    use App\Models\CompanySetting;
use Illuminate\Support\Facades\View;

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


public function boot()
{
    View::composer('*', function ($view) {

        $company = CompanySetting::first();

        $view->with('company', $company);
    });
}
}
