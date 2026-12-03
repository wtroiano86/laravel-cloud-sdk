<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Caches\ListCachesQuery;
use WTroiano\Cloud\Requests\Caches\StoreCacheRequest;
use WTroiano\Cloud\Requests\Caches\UpdateCacheRequest;
use WTroiano\Cloud\Response;

final readonly class Caches
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /caches
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listCaches(
        ListCachesQuery $query = new ListCachesQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/caches',
            ['filter[type]' => $query->filterType, 'filter[region]' => $query->filterRegion, 'filter[status]' => $query->filterStatus, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /caches
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createCache(
        StoreCacheRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/caches',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /caches/types
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listCacheTypes(

    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/caches/types',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /caches/{cache}
     *
     * @return Response<null>
     */
    public function deleteCache(
        string $cache,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/caches/'.Transport::segment($cache),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /caches/{cache}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getCache(
        string $cache,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/caches/'.Transport::segment($cache),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /caches/{cache}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateCache(
        string $cache,
        UpdateCacheRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/caches/'.Transport::segment($cache),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /caches/{cache}/metrics
     *
     * @return Response<array{'data': array{'hits_and_misses': array<string, mixed>, 'throughput': array<string, mixed>, 'size': array<string, mixed>, 'bandwidth_usage': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getCacheMetrics(
        string $cache,
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'hits_and_misses': array<string, mixed>, 'throughput': array<string, mixed>, 'size': array<string, mixed>, 'bandwidth_usage': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/caches/'.Transport::segment($cache).'/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /caches/{cache}/start
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function startCache(
        string $cache,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/caches/'.Transport::segment($cache).'/start',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /caches/{cache}/stop
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function stopCache(
        string $cache,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/caches/'.Transport::segment($cache).'/stop',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }
}
