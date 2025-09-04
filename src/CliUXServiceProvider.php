<?php

namespace aniket\CliUX;

use Illuminate\Support\ServiceProvider;

class CliUXServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('cliux', function () {
            return new CliUX;
        });
    }

    public function boot()
    {
        // Nothing yet, can publish config later
    }
}
