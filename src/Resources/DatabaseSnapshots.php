<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\DatabaseSnapshots\ListDatabaseSnapshotsQuery;
use WTroiano\Cloud\Requests\DatabaseSnapshots\StoreDatabaseSnapshotRequest;
use WTroiano\Cloud\Response;

final readonly class DatabaseSnapshots
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /database-snapshots/{databaseSnapshot}
     *
     * @return Response<null>
     */
    public function deleteADatabaseSnapshot(
        string $databaseSnapshot,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/database-snapshots/'.Transport::segment($databaseSnapshot),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /database-snapshots/{databaseSnapshot}
     *
     * @param  list<'database'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getADatabaseSnapshot(
        string $databaseSnapshot,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/database-snapshots/'.Transport::segment($databaseSnapshot),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /databases/clusters/{database}/snapshots
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listDatabaseSnapshots(
        string $database,
        ListDatabaseSnapshotsQuery $query = new ListDatabaseSnapshotsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters/'.Transport::segment($database).'/snapshots',
            ['include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /databases/clusters/{database}/snapshots
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createADatabaseSnapshot(
        string $database,
        StoreDatabaseSnapshotRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters/'.Transport::segment($database).'/snapshots',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
