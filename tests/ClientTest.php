<?php

declare(strict_types=1);

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response as HttpResponse;
use WTroiano\Cloud\ApiException;
use WTroiano\Cloud\AvatarUpload;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Requests\Applications\CreateApplicationRequest;
use WTroiano\Cloud\Requests\Applications\ListApplicationsQuery;
use WTroiano\Cloud\Requests\Environments\ListEnvironmentLogsQuery;
use WTroiano\Cloud\Requests\ObjectStorageBuckets\UpdateFilesystemRequest;

function cloudClient(MockHandler $handler): Client
{
    return new Client('test-token', new HttpClient(['handler' => $handler]));
}

it('sends bearer auth, bracketed filters, comma-separated includes and pagination', function (): void {
    $body = '{"data":[{"type":"applications","id":"app-1"}],"meta":{"current_page":2},"links":{"next":null}}';
    $mock = new MockHandler([new HttpResponse(200, [], $body)]);
    $page = cloudClient($mock)->applications()->listApplications(new ListApplicationsQuery(
        filterName: 'My app', include: ['organization', 'environments'], page: 2,
    ))->json();

    $request = $mock->getLastRequest();
    expect((string) $request->getUri())->toBe('https://cloud.laravel.com/api/applications?filter%5Bname%5D=My%20app&include=organization%2Cenvironments&page=2')
        ->and($request->getHeaderLine('Authorization'))->toBe('Bearer test-token')
        ->and($page)->toBe(json_decode($body, true));
});

it('writes JSON with explicit nulls and forwards a caller-owned idempotency key', function (): void {
    $mock = new MockHandler([new HttpResponse(201, [], '{"data":{"id":"app-1"}}')]);
    $response = cloudClient($mock)->applications()->createApplication(new CreateApplicationRequest(
        repository: 'acme/shop', name: 'Shop', region: 'us-east-2', buildCommand: null, sourceControlProviderType: 'github',
    ), idempotencyKey: 'operation-1');

    $request = $mock->getLastRequest();
    expect(json_decode((string) $request->getBody(), true))->toBe([
        'repository' => 'acme/shop', 'name' => 'Shop', 'region' => 'us-east-2', 'build_command' => null, 'source_control_provider_type' => 'github',
    ])->and($request->getHeaderLine('Content-Type'))->toBe('application/json')
        ->and($request->getHeaderLine('Idempotency-Key'))->toBe('operation-1')
        ->and($response->http->getStatusCode())->toBe(201)
        ->and($response->json()['data']['id'])->toBe('app-1');
});

it('encodes path segments, exploded arrays and false query values', function (): void {
    $mock = new MockHandler([new HttpResponse(200)]);
    cloudClient($mock)->environments()->listEnvironmentLogs('a/b', new ListEnvironmentLogsQuery(
        from: '2026-01-01', to: '2026-01-02', caseSensitive: false, instances: ['one', 'two'],
    ));
    $uri = $mock->getLastRequest()->getUri();
    expect($uri->getPath())->toBe('/api/environments/a%2Fb/logs')
        ->and($uri->getQuery())->toBe('case_sensitive=false&instances%5B%5D=one&instances%5B%5D=two&from=2026-01-01&to=2026-01-02');
});

it('uploads the original binary bytes in a named multipart file', function (): void {
    $mock = new MockHandler([new HttpResponse(200)]);
    cloudClient($mock)->applications()->uploadApplicationAvatar('app', new AvatarUpload("\x00\xff", 'logo.png'));
    $request = $mock->getLastRequest();
    expect($request->getHeaderLine('Content-Type'))->toStartWith('multipart/form-data; boundary=')
        ->and((string) $request->getBody())->toContain('name="avatar"; filename="logo.png"', "\x00\xff");
});

it('rejects invalid local inputs before sending a request', function (): void {
    $mock = new MockHandler;
    expect(fn (): Client => new Client(' '))->toThrow(InvalidArgumentException::class)
        ->and(fn (): AvatarUpload => new AvatarUpload('data', "a\nb"))->toThrow(InvalidArgumentException::class)
        ->and(fn (): WTroiano\Cloud\Response => cloudClient($mock)->applications()->deleteApplication('..'))->toThrow(InvalidArgumentException::class)
        ->and($mock->getLastRequest())->toBeNull();
});

it('distinguishes empty success, malformed JSON and HTTP failure', function (): void {
    $error = new HttpResponse(429, ['Retry-After' => '30'], '{"message":"Too many requests"}');
    $mock = new MockHandler([new HttpResponse(204), new HttpResponse(200, [], '{'), $error]);
    $apps = cloudClient($mock)->applications();
    expect($apps->deleteApplication('app')->json())->toBeNull()
        ->and(fn (): mixed => $apps->listApplications()->json())->toThrow(JsonException::class)
        ->and(fn (): WTroiano\Cloud\Response => $apps->listApplications())->toThrow(function (ApiException $exception) use ($error): void {
            expect($exception->getCode())->toBe(429)->and($exception->response)->toBe($error);
        });
});

it('propagates connection failure without replaying a write', function (): void {
    $failure = new ConnectException('connect failed', new Request('POST', 'https://cloud.laravel.com/api/applications'));
    $mock = new MockHandler([$failure, new HttpResponse(201)]);
    expect(fn (): WTroiano\Cloud\Response => cloudClient($mock)->applications()->createApplication(new CreateApplicationRequest('acme/shop', 'Shop', 'us-east-2')))
        ->toThrow(ConnectException::class)
        ->and($mock->count())->toBe(1);
});

it('distinguishes omitted settings from clearing a nullable nested object', function (): void {
    $mock = new MockHandler([new HttpResponse(200), new HttpResponse(200)]);
    $buckets = cloudClient($mock)->objectStorageBuckets();
    $buckets->updateObjectStorageBucket('bucket', new UpdateFilesystemRequest);

    expect((string) $mock->getLastRequest()->getBody())->toBe('{}');

    $buckets->updateObjectStorageBucket('bucket', new UpdateFilesystemRequest(corsSettings: null));
    expect((string) $mock->getLastRequest()->getBody())->toBe('{"cors_settings":null}');
});
