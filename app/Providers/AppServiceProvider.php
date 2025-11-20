<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;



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
    public function boot()
    {
        Validator::extend('custom_email', function ($attribute, $value, $parameters, $validator) {
            // Validación personalizada
            return preg_match('/^[^@\x00-\x1F\x7F-\xFF]+@[^\s@]+\.[^\s@]+$/u', $value);

        });
    }
}
