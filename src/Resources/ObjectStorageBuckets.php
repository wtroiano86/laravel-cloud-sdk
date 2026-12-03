<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\ObjectStorageBuckets\ListObjectStorageBucketsQuery;
use WTroiano\Cloud\Requests\ObjectStorageBuckets\StoreFilesystemRequest;
use WTroiano\Cloud\Requests\ObjectStorageBuckets\UpdateFilesystemRequest;
use WTroiano\Cloud\Response;

final readonly class ObjectStorageBuckets
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /buckets
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listObjectStorageBuckets(
        ListObjectStorageBucketsQuery $query = new ListObjectStorageBucketsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/buckets',
            ['filter[type]' => $query->filterType, 'filter[status]' => $query->filterStatus, 'filter[visibility]' => $query->filterVisibility, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /buckets
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createObjectStorageBucket(
        StoreFilesystemRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/buckets',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /buckets/{filesystem}
     *
     * @return Response<null>
     */
    public function deleteObjectStorageBucket(
        string $filesystem,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/buckets/'.Transport::segment($filesystem),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /buckets/{filesystem}
     *
     * @param  list<'keys'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getObjectStorageBucket(
        string $filesystem,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/buckets/'.Transport::segment($filesystem),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /buckets/{filesystem}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateObjectStorageBucket(
        string $filesystem,
        UpdateFilesystemRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/buckets/'.Transport::segment($filesystem),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
