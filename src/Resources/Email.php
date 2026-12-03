<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Email\AttachResendRequest;
use WTroiano\Cloud\Requests\Email\ListSendingDomainsQuery;
use WTroiano\Cloud\Requests\Email\UpdateResendRequest;
use WTroiano\Cloud\Response;

final readonly class Email
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /environments/{environment}/resend
     *
     * @return Response<null>
     */
    public function detachResendFromEnvironment(
        string $environment,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment).'/resend',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /environments/{environment}/resend
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateEnvironmentResendSender(
        string $environment,
        UpdateResendRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/environments/'.Transport::segment($environment).'/resend',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/resend
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function attachResendToEnvironment(
        string $environment,
        AttachResendRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/resend',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/resend/keys
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listReusableSendingKeys(
        string $environment,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/resend/keys',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /resend/domains
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listSendingDomains(
        ListSendingDomainsQuery $query = new ListSendingDomainsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/resend/domains',
            ['filter[name]' => $query->filterName, 'filter[status]' => $query->filterStatus, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
