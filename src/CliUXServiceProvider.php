<?php

namespace aniket\CliUX;

use Illuminate\Support\ServiceProvider;

class CliUXServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register(): void
    {
        // Bind CliUXManager as a singleton
        $this->app->singleton('cliux', function ($app) {
            return new CliUXManager();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // If you need to publish configs, add here later
        // Example:
        // $this->publishes([
        //     __DIR__ . '/../config/cliux.php' => config_path('cliux.php'),
        // ], 'config');
    }
}
