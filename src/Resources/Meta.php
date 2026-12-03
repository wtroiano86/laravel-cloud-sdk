<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Meta\SubmitAgentFeedbackRequest;
use WTroiano\Cloud\Response;

final readonly class Meta
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /feedback
     *
     * @return Response<array<string, mixed>>
     */
    public function submitAgentFeedback(
        SubmitAgentFeedbackRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/feedback',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /meta/organization
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}>
     */
    public function getOrganization(

    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/meta/organization',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /meta/regions
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listRegions(

    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/meta/regions',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /meta/token
     *
     * @return Response<null>
     */
    public function revokeCurrentToken(

    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/meta/token',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /meta/token
     *
     * @return Response<array{'data': array{'name': string, 'abilities': list<string>, 'expires_at': string|null, 'created_at': string|null}}>
     */
    public function getCurrentToken(

    ): Response {
        /** @var Response<array{'data': array{'name': string, 'abilities': list<string>, 'expires_at': string|null, 'created_at': string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            '/meta/token',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
