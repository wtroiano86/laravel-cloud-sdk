<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Laravel\CloudServiceProvider;
use WTroiano\Cloud\Laravel\Facades\Cloud;

require __DIR__.'/vendor/autoload.php';

$_ENV['LARAVEL_CLOUD_TOKEN'] = 'fixture-token';
$app = Application::configure(basePath: __DIR__)->create();
$app->make(Kernel::class)->bootstrap();

if (! $app->providerIsLoaded(CloudServiceProvider::class) || ! Cloud::getFacadeRoot() instanceof Client || Cloud::getFacadeRoot() !== $app->make(Client::class)) {
    throw new RuntimeException('Laravel did not discover the SDK and resolve its configured client.');
}
