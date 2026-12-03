<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Requests\DatabaseRestores\StoreDatabaseRestoreRequest;
use WTroiano\Cloud\Response;

final readonly class DatabaseRestores
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /databases/clusters/{database}/restore
     *
     * @return Response<array<string, mixed>>
     */
    public function createADatabaseRestore(
        string $database,
        StoreDatabaseRestoreRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/databases/clusters/'.Transport::segment($database).'/restore',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
