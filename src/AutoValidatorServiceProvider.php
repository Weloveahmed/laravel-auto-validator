<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Support\ServiceProvider;

class AutoValidatorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/auto-validator.php', 'auto-validator');

        $this->app->singleton('auto-validator', function ($app) {
            return new AutoValidatorManager($app);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/auto-validator.php' => config_path('auto-validator.php'),
            ], 'auto-validator-config');

            $this->commands([
                Console\Commands\MakeOverrideCommand::class,
                Console\Commands\MakeProfileCommand::class,
                Console\Commands\MakeRequestCommand::class,
            ]);
        }
    }
}
