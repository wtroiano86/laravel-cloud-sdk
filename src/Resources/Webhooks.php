<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Webhooks\ListWebhookEndpointsQuery;
use WTroiano\Cloud\Requests\Webhooks\StoreWebhookEndpointRequest;
use WTroiano\Cloud\Requests\Webhooks\UpdateWebhookEndpointRequest;
use WTroiano\Cloud\Response;

final readonly class Webhooks
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /environments/{environment}/webhook-endpoints
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listWebhookEndpoints(
        string $environment,
        ListWebhookEndpointsQuery $query = new ListWebhookEndpointsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/webhook-endpoints',
            ['include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/webhook-endpoints
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createWebhookEndpoint(
        string $environment,
        StoreWebhookEndpointRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/webhook-endpoints',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /webhook-endpoints/{webhookEndpoint}
     *
     * @return Response<null>
     */
    public function deleteWebhookEndpoint(
        string $webhookEndpoint,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /webhook-endpoints/{webhookEndpoint}
     *
     * @param  list<'subscribables'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getWebhookEndpoint(
        string $webhookEndpoint,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /webhook-endpoints/{webhookEndpoint}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateWebhookEndpoint(
        string $webhookEndpoint,
        UpdateWebhookEndpointRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /webhook-endpoints/{webhookEndpoint}/deliveries
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listWebhookDeliveries(
        string $webhookEndpoint,
        ?int $page = null,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint).'/deliveries',
            ['page' => $page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /webhook-endpoints/{webhookEndpoint}/secret
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function rotateWebhookEndpointSecret(
        string $webhookEndpoint,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint).'/secret',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /webhook-endpoints/{webhookEndpoint}/test
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}>
     */
    public function sendTestWebhookDelivery(
        string $webhookEndpoint,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            '/webhook-endpoints/'.Transport::segment($webhookEndpoint).'/test',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }
}
