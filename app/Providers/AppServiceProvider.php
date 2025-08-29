<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    // public function boot()
    // {
    //     if($this->app->environment('live')) {
    //         URL::forceScheme('https');
    //     }
    //     Paginator::useBootstrap();
    // }
   

public function boot()
{
    if (request()->is('admin/*')) {
        Config::set('session.cookie', 'admin_session');
    } elseif (request()->is('company/*')) {
        Config::set('session.cookie', 'company_session');
    }
}

}
