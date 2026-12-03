# Laravel Cloud SDK for PHP

A PHP 8.5 client for the [Laravel Cloud API](https://cloud.laravel.com/api-docs/api.json). The [method reference](API.md) covers all 185 operations in the bundled specification, including legacy database endpoints. The client works in standalone PHP and integrates with Laravel 13.

## Install and authenticate

Use PHP 8.5.x with the mbstring extension and Composer. The Composer package name is `wtroiano/laravel-cloud-sdk`. For a local installation, register this checkout in your application's Composer repositories, then require it. Once v0.1.0 is available in your Composer repository, use `composer require wtroiano/laravel-cloud-sdk:^0.1.0`.

```sh
composer config repositories.laravel-cloud path /absolute/path/to/laravel-cloud-sdk
composer require 'wtroiano/laravel-cloud-sdk:@dev'
```

## First request

Create a Laravel Cloud API token with the `application.view` permission and expose it to the PHP process as `LARAVEL_CLOUD_TOKEN`. Save this file beside your application's `composer.json` and run it with PHP. It prints the IDs from the first page of applications.

```php
<?php

use WTroiano\Cloud\Client;

require __DIR__.'/vendor/autoload.php';

$cloud = new Client(getenv('LARAVEL_CLOUD_TOKEN') ?: '');
$page = $cloud->applications()->listApplications()->json();

foreach ($page['data'] as $application) {
    echo $application['id'], PHP_EOL;
}
```

## Filters and pagination

Pass filters, includes and the page number as named arguments to the operation's query object. This example prints matching application IDs across every page. The SDK makes one request per iteration.

```php
use WTroiano\Cloud\Requests\Applications\ListApplicationsQuery;

$pageNumber = 1;
do {
    $page = $cloud->applications()->listApplications(new ListApplicationsQuery(
        filterName: 'Shop',
        include: ['environments'],
        page: $pageNumber,
    ))->json();

    foreach ($page['data'] as $application) {
        echo $application['id'], PHP_EOL;
    }
    $pageNumber++;
} while ($pageNumber <= $page['meta']['last_page']);
```

Cursor-based operations such as environment logs expose `meta.cursor`. Pass the returned cursor with the same time range and filters to continue reading. Each resource's reference lists its PHP method signatures, request types and documented success statuses.

## Write requests

Creating an application requires `application.create`. Supply the repository and region for your organization. Generate the operation ID once and save it with the job or record that owns the write. A retry must reuse the saved ID with the same request.

```php
use WTroiano\Cloud\Requests\Applications\CreateApplicationRequest;

$operationId = bin2hex(random_bytes(16)); // Save before the first attempt.

$response = $cloud->applications()->createApplication(new CreateApplicationRequest(
    repository: 'acme/shop',
    name: 'Shop',
    region: 'us-east-2',
    sourceControlProviderType: 'github',
), idempotencyKey: $operationId);

$id = $response->json()['data']['id'];
```

The default client sends each call once. Optional DTO fields are omitted until supplied. Passing `null` to a nullable body field sends JSON null. Cloud enforces permissions, validation constraints and resource state.

Upload an application avatar with `$cloud->applications()->uploadApplicationAvatar($id, new AvatarUpload($bytes, 'logo.png'))`. Import `WTroiano\Cloud\AvatarUpload`. Its contents accept binary strings and PSR-7 streams.

## Responses and errors

`json()` decodes JSON into associative arrays, preserves large integers as strings and returns null for an empty body. Invalid JSON raises `JsonException`. The public `http` property exposes the original PSR-7 response, including headers and status. A non-2xx response throws `WTroiano\Cloud\ApiException`. Its code is the HTTP status and its `response` property retains Cloud's error body and headers, including validation details and retry timing. Connection failures propagate from Guzzle. To customize or mock transport, pass a Guzzle client as the named `http` argument.

For example, after a rejected write you can inspect `$exception->response->getStatusCode()` in a `catch (ApiException $exception)` block. On HTTP 422, decode `(string) $exception->response->getBody()` and inspect `message` and `errors` when present. On HTTP 429, read `$exception->response->getHeaderLine('Retry-After')` for the server's retry guidance when supplied.

## Laravel

Set `LARAVEL_CLOUD_TOKEN` in your application's environment. Laravel package discovery registers `WTroiano\Cloud\Client` as a singleton. Inject it into a service or call `WTroiano\Cloud\Laravel\Facades\Cloud::applications()->listApplications()`. To publish the configuration, run `php artisan vendor:publish --tag=laravel-cloud-config`.

## Development

Install development dependencies with `composer install`. Replace `openapi/api.json` with the upstream specification and run `composer generate` to refresh the typed methods and reference. Review signature changes before updating consumers. Python 3 drives generation and PHP 8.5 runs the formatter and analyzers. Run `composer test:release` for generation drift, style, refactoring, static analysis, Pest type and line coverage, dependency audit and the packaged-consumer check. Enable Xdebug coverage or PCOV for line coverage.

## License

The SDK is distributed under the [MIT license](LICENSE). See the [changelog](CHANGELOG.md) for release notes.
