<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\DatabaseUsers\ListDatabaseUsersQuery;
use WTroiano\Cloud\Requests\DatabaseUsers\StoreDatabaseUserRequest;
use WTroiano\Cloud\Requests\DatabaseUsers\UpdateDatabaseUserRequest;
use WTroiano\Cloud\Response;

final readonly class DatabaseUsers
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /databases/clusters/{database}/users
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listDatabaseUsers(
        string $database,
        ListDatabaseUsersQuery $query = new ListDatabaseUsersQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters/'.Transport::segment($database).'/users',
            ['include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /databases/clusters/{database}/users
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createADatabaseUser(
        string $database,
        StoreDatabaseUserRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters/'.Transport::segment($database).'/users',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /databases/clusters/{database}/users/{databaseUser}
     *
     * @return Response<null>
     */
    public function deleteADatabaseUser(
        string $database,
        string $databaseUser,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/databases/clusters/'.Transport::segment($database).'/users/'.Transport::segment($databaseUser),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /databases/clusters/{database}/users/{databaseUser}
     *
     * @param  list<'database'|'databases'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getADatabaseUser(
        string $database,
        string $databaseUser,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/databases/clusters/'.Transport::segment($database).'/users/'.Transport::segment($databaseUser),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /databases/clusters/{database}/users/{databaseUser}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateADatabaseUser(
        string $database,
        string $databaseUser,
        UpdateDatabaseUserRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/databases/clusters/'.Transport::segment($database).'/users/'.Transport::segment($databaseUser),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
