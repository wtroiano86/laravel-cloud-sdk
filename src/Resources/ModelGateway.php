<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\ModelGateway\ListModelGatewayKeysQuery;
use WTroiano\Cloud\Requests\ModelGateway\ListModelGatewayModelsQuery;
use WTroiano\Cloud\Requests\ModelGateway\ListModelGatewayRequestsQuery;
use WTroiano\Cloud\Requests\ModelGateway\StoreModelGatewayKeyRequest;
use WTroiano\Cloud\Requests\ModelGateway\TopUpModelGatewayCreditsRequest;
use WTroiano\Cloud\Requests\ModelGateway\UpdateModelGatewayKeyRequest;
use WTroiano\Cloud\Response;

final readonly class ModelGateway
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /model-gateway/credits
     *
     * @return Response<array{'data': array{'balance_cents': int, 'auto_top_up': array<string, mixed>|null, 'minimum_top_up_cents': int, 'minimum_threshold_cents': int}}>
     */
    public function getModelGatewayCredits(

    ): Response {
        /** @var Response<array{'data': array{'balance_cents': int, 'auto_top_up': array<string, mixed>|null, 'minimum_top_up_cents': int, 'minimum_threshold_cents': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/credits',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /model-gateway/credits/top-ups
     *
     * @return Response<array<string, mixed>>
     */
    public function topUpModelGatewayCredits(
        TopUpModelGatewayCreditsRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/model-gateway/credits/top-ups',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /model-gateway/keys
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listModelGatewayKeys(
        ListModelGatewayKeysQuery $query = new ListModelGatewayKeysQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/keys',
            ['filter[name]' => $query->filterName, 'sort' => is_array($query->sort) ? implode(',', $query->sort) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /model-gateway/keys
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createModelGatewayKey(
        StoreModelGatewayKeyRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/model-gateway/keys',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /model-gateway/keys/{modelGatewayKey}
     *
     * @return Response<null>
     */
    public function revokeModelGatewayKey(
        string $modelGatewayKey,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/model-gateway/keys/'.Transport::segment($modelGatewayKey),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /model-gateway/keys/{modelGatewayKey}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getModelGatewayKey(
        string $modelGatewayKey,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/keys/'.Transport::segment($modelGatewayKey),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /model-gateway/keys/{modelGatewayKey}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateModelGatewayKey(
        string $modelGatewayKey,
        UpdateModelGatewayKeyRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/model-gateway/keys/'.Transport::segment($modelGatewayKey),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /model-gateway/logs
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first': string, 'last': string, 'prev': string|null, 'next': string|null}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string, 'per_page': int, 'to': int|null, 'total': int, 'period': string}}>
     */
    public function listModelGatewayRequests(
        ListModelGatewayRequestsQuery $query = new ListModelGatewayRequestsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first': string, 'last': string, 'prev': string|null, 'next': string|null}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string, 'per_page': int, 'to': int|null, 'total': int, 'period': string}}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/logs',
            ['period' => $query->period, 'sort' => $query->sort, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /model-gateway/metrics
     *
     * @param  '1h'|'24h'|'7d'|'30d'|null  $period
     * @return Response<array{'data': array{'requests': array<string, mixed>, 'tokens': array<string, mixed>, 'cost': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getModelGatewayMetrics(
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'requests': array<string, mixed>, 'tokens': array<string, mixed>, 'cost': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /model-gateway/models
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first': string|null, 'last': string|null, 'prev': string|null, 'next': string|null}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listModelGatewayModels(
        ListModelGatewayModelsQuery $query = new ListModelGatewayModelsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first': string|null, 'last': string|null, 'prev': string|null, 'next': string|null}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/models',
            ['filter[name]' => $query->filterName, 'filter[id]' => $query->filterId, 'filter[provider]' => $query->filterProvider, 'filter[format]' => $query->filterFormat, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /model-gateway/models/{model}
     *
     * @return Response<array{'data': array{'id': string, 'name': string, 'provider': string, 'provider_label': string, 'format': string, 'endpoint': string, 'aliases': list<string>, 'context_window': int|null, 'max_output_tokens': int|null, 'description': string|null, 'info_url': string|null, 'terms_url': string|null}}>
     */
    public function getModelGatewayModel(
        string $model,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'name': string, 'provider': string, 'provider_label': string, 'format': string, 'endpoint': string, 'aliases': list<string>, 'context_window': int|null, 'max_output_tokens': int|null, 'description': string|null, 'info_url': string|null, 'terms_url': string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            '/model-gateway/models/'.Transport::segment($model),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
