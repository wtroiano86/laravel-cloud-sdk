<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\WebSocketClusters\ListWebSocketClustersQuery;
use WTroiano\Cloud\Requests\WebSocketClusters\StoreWebsocketServerRequest;
use WTroiano\Cloud\Requests\WebSocketClusters\UpdateWebsocketServerRequest;
use WTroiano\Cloud\Response;

final readonly class WebSocketClusters
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /websocket-servers
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listWebSocketClusters(
        ListWebSocketClustersQuery $query = new ListWebSocketClustersQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-servers',
            ['filter[type]' => $query->filterType, 'filter[region]' => $query->filterRegion, 'filter[status]' => $query->filterStatus, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /websocket-servers
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createWebSocketCluster(
        StoreWebsocketServerRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/websocket-servers',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /websocket-servers/types
     *
     * @return Response<array{'data': list<array<string, mixed>>}>
     */
    public function listWebSocketClusterTypes(

    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-servers/types',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /websocket-servers/{websocketServer}
     *
     * @return Response<null>
     */
    public function deleteWebSocketCluster(
        string $websocketServer,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/websocket-servers/'.Transport::segment($websocketServer),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /websocket-servers/{websocketServer}
     *
     * @param  list<'applications'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getWebSocketCluster(
        string $websocketServer,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-servers/'.Transport::segment($websocketServer),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /websocket-servers/{websocketServer}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateWebSocketCluster(
        string $websocketServer,
        UpdateWebsocketServerRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/websocket-servers/'.Transport::segment($websocketServer),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /websocket-servers/{websocketServer}/metrics
     *
     * @return Response<array{'data': array{'connection_count': array<string, mixed>, 'message_rate': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getWebSocketClusterMetrics(
        string $websocketServer,
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'connection_count': array<string, mixed>, 'message_rate': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/websocket-servers/'.Transport::segment($websocketServer).'/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /websocket-servers/{websocketServer}/start
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function startWebSocketCluster(
        string $websocketServer,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/websocket-servers/'.Transport::segment($websocketServer).'/start',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /websocket-servers/{websocketServer}/stop
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function stopWebSocketCluster(
        string $websocketServer,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/websocket-servers/'.Transport::segment($websocketServer).'/stop',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }
}
