<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\EdgeNetworks\ListEdgeNetworksQuery;
use WTroiano\Cloud\Requests\EdgeNetworks\StoreEdgeNetworkRuleRequest;
use WTroiano\Cloud\Requests\EdgeNetworks\UpdateEdgeNetworkRuleRequest;
use WTroiano\Cloud\Response;

final readonly class EdgeNetworks
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /edge-networks
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listEdgeNetworks(
        ListEdgeNetworksQuery $query = new ListEdgeNetworksQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/edge-networks',
            ['filter[name]' => $query->filterName, 'filter[domain]' => $query->filterDomain, 'filter[status]' => $query->filterStatus, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /edge-networks/{edgeNetwork}/rulesets
     *
     * @return Response<array{'data': list<string>}>
     */
    public function listRulesets(
        string $edgeNetwork,
    ): Response {
        /** @var Response<array{'data': list<string>}> $response */
        $response = $this->transport->request(
            'GET',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}
     *
     * @return Response<array{'data': array{'type': string, 'label': string, 'actions'?: list<array<string, mixed>>, 'fields'?: list<array<string, mixed>>, 'settings_schema'?: array<string, mixed>}}>
     */
    public function getARuleset(
        string $edgeNetwork,
        string $ruleset,
    ): Response {
        /** @var Response<array{'data': array{'type': string, 'label': string, 'actions'?: list<array<string, mixed>>, 'fields'?: list<array<string, mixed>>, 'settings_schema'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listRules(
        string $edgeNetwork,
        string $ruleset,
        ?int $page = null,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset).'/rules',
            ['page' => $page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}>
     */
    public function createARule(
        string $edgeNetwork,
        string $ruleset,
        StoreEdgeNetworkRuleRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset).'/rules',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}
     *
     * @return Response<null>
     */
    public function deleteARule(
        string $edgeNetwork,
        string $ruleset,
        string $rule,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset).'/rules/'.Transport::segment($rule),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}>
     */
    public function getARule(
        string $edgeNetwork,
        string $ruleset,
        string $rule,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset).'/rules/'.Transport::segment($rule),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}>
     */
    public function updateARule(
        string $edgeNetwork,
        string $ruleset,
        string $rule,
        UpdateEdgeNetworkRuleRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/edge-networks/'.Transport::segment($edgeNetwork).'/rulesets/'.Transport::segment($ruleset).'/rules/'.Transport::segment($rule),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
