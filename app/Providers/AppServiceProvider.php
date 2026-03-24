<?php

namespace App\Providers;

use Igaster\LaravelTheme\Facades\Theme;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //分页
        Paginator::useTailwind();

        //模版主题 跟随 APP_NAME
        Theme::set(env('APP_NAME'));

        //origin不走SSL
        if (str_contains(request()->host(), 'origin')) {
            URL::forceScheme('http');
        }
    }
}
