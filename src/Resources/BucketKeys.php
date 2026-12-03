<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\BucketKeys\ListObjectStorageKeysQuery;
use WTroiano\Cloud\Requests\BucketKeys\StoreFilesystemKeyRequest;
use WTroiano\Cloud\Requests\BucketKeys\UpdateFilesystemKeyRequest;
use WTroiano\Cloud\Response;

final readonly class BucketKeys
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /bucket-keys/{filesystemKey}
     *
     * @return Response<null>
     */
    public function deleteObjectStorageKey(
        string $filesystemKey,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/bucket-keys/'.Transport::segment($filesystemKey),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /bucket-keys/{filesystemKey}
     *
     * @param  list<'filesystem'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getObjectStorageKey(
        string $filesystemKey,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/bucket-keys/'.Transport::segment($filesystemKey),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /bucket-keys/{filesystemKey}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateObjectStorageKey(
        string $filesystemKey,
        UpdateFilesystemKeyRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/bucket-keys/'.Transport::segment($filesystemKey),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /buckets/{filesystem}/keys
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listObjectStorageKeys(
        string $filesystem,
        ListObjectStorageKeysQuery $query = new ListObjectStorageKeysQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/buckets/'.Transport::segment($filesystem).'/keys',
            ['include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /buckets/{filesystem}/keys
     *
     * @return Response<array<string, mixed>>
     */
    public function createObjectStorageKey(
        string $filesystem,
        StoreFilesystemKeyRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/buckets/'.Transport::segment($filesystem).'/keys',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
