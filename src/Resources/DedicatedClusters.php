<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\DedicatedClusters\ListDedicatedClustersQuery;
use WTroiano\Cloud\Response;

final readonly class DedicatedClusters
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /dedicated-clusters
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listDedicatedClusters(
        ListDedicatedClustersQuery $query = new ListDedicatedClustersQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/dedicated-clusters',
            ['filter[region]' => $query->filterRegion, 'filter[type]' => $query->filterType, 'filter[status]' => $query->filterStatus, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
