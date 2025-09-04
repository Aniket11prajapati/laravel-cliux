<?php

namespace aniket\CliUX;

use Illuminate\Support\ServiceProvider;

class CliUXServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('cliux', function ($app) {
            return new CliUXManager(); // ← create this class to handle logic
        });
    }

    public function boot()
    {
        //
    }
}
