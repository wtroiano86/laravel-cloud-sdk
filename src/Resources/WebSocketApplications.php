<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\WebSocketApplications\ListWebSocketApplicationsQuery;
use WTroiano\Cloud\Requests\WebSocketApplications\StoreWebsocketApplicationRequest;
use WTroiano\Cloud\Requests\WebSocketApplications\UpdateWebsocketApplicationRequest;
use WTroiano\Cloud\Response;

final readonly class WebSocketApplications
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /websocket-applications/{websocketApplication}
     *
     * @return Response<null>
     */
    public function deleteWebSocketApplication(
        string $websocketApplication,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/websocket-applications/'.Transport::segment($websocketApplication),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /websocket-applications/{websocketApplication}
     *
     * @param  list<'server'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getWebSocketApplication(
        string $websocketApplication,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-applications/'.Transport::segment($websocketApplication),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /websocket-applications/{websocketApplication}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateWebSocketApplication(
        string $websocketApplication,
        UpdateWebsocketApplicationRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/websocket-applications/'.Transport::segment($websocketApplication),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /websocket-applications/{websocketApplication}/metrics
     *
     * @return Response<array{'data': array{'connection_count': array<string, mixed>, 'message_rate': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getWebSocketApplicationMetrics(
        string $websocketApplication,
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'connection_count': array<string, mixed>, 'message_rate': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-applications/'.Transport::segment($websocketApplication).'/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /websocket-servers/{websocketServer}/applications
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listWebSocketApplications(
        string $websocketServer,
        ListWebSocketApplicationsQuery $query = new ListWebSocketApplicationsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-servers/'.Transport::segment($websocketServer).'/applications',
            ['include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /websocket-servers/{websocketServer}/applications
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createWebSocketApplication(
        string $websocketServer,
        StoreWebsocketApplicationRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/websocket-servers/'.Transport::segment($websocketServer).'/applications',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
