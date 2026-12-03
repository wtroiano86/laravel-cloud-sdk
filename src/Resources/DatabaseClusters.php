<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\DatabaseClusters\ListDatabaseClustersQuery;
use WTroiano\Cloud\Requests\DatabaseClusters\ListDatabasePresetsQuery;
use WTroiano\Cloud\Requests\DatabaseClusters\StoreDatabaseRequest;
use WTroiano\Cloud\Requests\DatabaseClusters\UpdateDatabaseRequest;
use WTroiano\Cloud\Response;

final readonly class DatabaseClusters
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /databases/clusters
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listDatabaseClusters(
        ListDatabaseClustersQuery $query = new ListDatabaseClustersQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters',
            ['filter[name]' => $query->filterName, 'filter[type]' => $query->filterType, 'filter[region]' => $query->filterRegion, 'filter[status]' => $query->filterStatus, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /databases/clusters
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createDatabaseCluster(
        StoreDatabaseRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /databases/clusters/{database}
     *
     * @return Response<null>
     */
    public function deleteDatabaseCluster(
        string $database,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/databases/clusters/'.Transport::segment($database),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /databases/clusters/{database}
     *
     * @param  list<'databases'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getDatabaseCluster(
        string $database,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters/'.Transport::segment($database),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /databases/clusters/{database}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateDatabaseCluster(
        string $database,
        UpdateDatabaseRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/databases/clusters/'.Transport::segment($database),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /databases/clusters/{database}/metrics
     *
     * @return Response<array{'data': array{'cpu_usage': array<string, mixed>, 'compute_hours': array<string, mixed>, 'memory_usage': array<string, mixed>, 'writes': array<string, mixed>, 'storage_usage': array<string, mixed>, 'replica_lag': list<string>, 'connections': array<string, mixed>|list<mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getDatabaseClusterMetrics(
        string $database,
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'cpu_usage': array<string, mixed>, 'compute_hours': array<string, mixed>, 'memory_usage': array<string, mixed>, 'writes': array<string, mixed>, 'storage_usage': array<string, mixed>, 'replica_lag': list<string>, 'connections': array<string, mixed>|list<mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters/'.Transport::segment($database).'/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /databases/clusters/{database}/start
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function startDatabaseCluster(
        string $database,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters/'.Transport::segment($database).'/start',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /databases/clusters/{database}/stop
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function stopDatabaseCluster(
        string $database,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters/'.Transport::segment($database).'/stop',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /databases/presets
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listDatabasePresets(
        ListDatabasePresetsQuery $query,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/presets',
            ['type' => $query->type, 'region' => $query->region],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /databases/types
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listDatabaseTypes(

    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/types',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
