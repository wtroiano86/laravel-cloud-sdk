<?php

declare(strict_types=1);

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response as HttpResponse;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Resources\ResourceAccessors;

/** Minimal inputs for exercising every generated public signature through the transport. */
function fixtureValue(ReflectionType $type): mixed
{
    if ($type instanceof ReflectionUnionType) {
        return fixtureValue($type->getTypes()[0]);
    }

    $name = $type->getName();

    return match ($name) {
        'string', 'mixed' => 'sample',
        'float' => 1.5,
        'int' => 1,
        'bool' => false,
        'array' => [],
        'stdClass' => new stdClass,
        StreamInterface::class => Utils::streamFor('sample'),
        default => fixtureObject($name),
    };
}

function fixtureObject(string $class): object
{
    $constructor = new ReflectionMethod($class, '__construct');
    $args = fixtureArguments($constructor);

    return new $class(...$args);
}

function fixtureArguments(ReflectionFunctionAbstract $method): array
{
    $args = [];
    foreach ($method->getParameters() as $parameter) {
        if (! $parameter->isOptional()) {
            $args[$parameter->getName()] = fixtureValue($parameter->getType());
        }
    }

    return $args;
}

it('sends every contracted verb and path through its named resource method', function (): void {
    $mock = new MockHandler;
    $client = new Client('token', http: new HttpClient(['handler' => $mock]));
    $expected = [];
    foreach (glob(__DIR__.'/../openapi/*.json') as $file) {
        $contract = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        foreach ($contract['paths'] as $path => $item) {
            foreach ($item as $method => $op) {
                if (isset($op['operationId'])) {
                    $expected[mb_strtoupper($method).' '.$path] = true;
                }
            }
        }
    }

    expect($expected)->toHaveCount(185);
    foreach (new ReflectionClass(ResourceAccessors::class)->getMethods() as $accessor) {
        $resource = $client->{$accessor->name}();
        foreach (new ReflectionClass($resource)->getMethods() as $op) {
            if ($op->isConstructor()) {
                continue;
            }

            preg_match('~\* ([A-Z]+) (/\S+)~', $op->getDocComment(), $route);
            [$method, $path] = [$route[1], $route[2]];
            $key = "$method $path";
            expect($expected)->toHaveKey($key);
            unset($expected[$key]);
            $mock->append(new HttpResponse(200));
            $args = fixtureArguments($op);
            preg_match_all('/\{([^}]+)\}/', $path, $parameters);
            $segments = [];
            foreach ($parameters[1] as $name) {
                $args[$name] = $name.'/id';
                $segments['{'.$name.'}'] = rawurlencode($args[$name]);
            }

            $op->invokeArgs($resource, $args);
            $request = $mock->getLastRequest();
            expect($request->getMethod())->toBe($method)
                ->and($request->getUri()->getPath())->toBe('/api'.strtr($path, $segments));
        }
    }

    expect($expected)->toBe([]);
});

it('serializes minimal input models as JSON objects without omission markers', function (): void {
    foreach (glob(__DIR__.'/../src/Requests/*/*.php') as $file) {
        $object = fixtureObject('WTroiano\\Cloud\\Requests\\'.basename(dirname($file)).'\\'.basename($file, '.php'));
        expect($object)->toBeInstanceOf(Fields::class);
        $json = json_encode($object, JSON_THROW_ON_ERROR);
        expect($json)->toStartWith('{');
        foreach ($object->fields() as $key => $value) {
            expect(property_exists(json_decode($json, flags: JSON_THROW_ON_ERROR), $key))
                ->toBe($value !== Omitted::Value);
        }
    }
});
