<?php

declare(strict_types=1);

namespace WTroiano\Cloud\Laravel;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use WTroiano\Cloud\Client;

final class CloudServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/laravel-cloud.php', 'laravel-cloud');
        $this->app->singleton(static function (Application $app): Client {
            $config = $app->make(Repository::class);

            return new Client($config->string('laravel-cloud.token'));
        });
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../../config/laravel-cloud.php' => $this->app->configPath('laravel-cloud.php')], 'laravel-cloud-config');
    }
}
