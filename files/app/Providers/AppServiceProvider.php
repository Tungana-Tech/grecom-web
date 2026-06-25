<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\View;
use DB;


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

            View::composer('*', function ($view) {
        $view->with('global_currency', DB::table('payment_settings')->value('currency') );
    });
    

        
            Paginator::useBootstrapFive();
    }
}
