<?php

declare(strict_types=1);

use Orchestra\Testbench\TestCase;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Laravel\CloudServiceProvider;
use WTroiano\Cloud\Laravel\Facades\Cloud;

uses(TestCase::class);

it('resolves the configured singleton through the facade and publishes its configuration', function (): void {
    $this->app->register(CloudServiceProvider::class);
    $this->app['config']->set('laravel-cloud.token', 'token');
    expect(Cloud::getFacadeRoot())->toBe($this->app->make(Client::class))->toBeInstanceOf(Client::class);
    $paths = CloudServiceProvider::pathsToPublish(CloudServiceProvider::class, 'laravel-cloud-config');
    expect($paths)->toContain($this->app->configPath('laravel-cloud.php'));
});
