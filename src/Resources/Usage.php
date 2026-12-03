<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Usage\GetUsageQuery;
use WTroiano\Cloud\Response;

final readonly class Usage
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /usage
     *
     * @return Response<array{'data': array{'summary': array<string, mixed>, 'resources': array<string, mixed>, 'addons': array<string, mixed>, 'application_totals': array<string, mixed>, 'environment_usage': array<string, mixed>|null, 'private_cloud': array<string, mixed>|null}, 'meta': array{'currency': string, 'period': int, 'available_periods': list<array<string, mixed>>, 'last_updated_at': string}}>
     */
    public function getUsage(
        GetUsageQuery $query = new GetUsageQuery(),
    ): Response {
        /** @var Response<array{'data': array{'summary': array<string, mixed>, 'resources': array<string, mixed>, 'addons': array<string, mixed>, 'application_totals': array<string, mixed>, 'environment_usage': array<string, mixed>|null, 'private_cloud': array<string, mixed>|null}, 'meta': array{'currency': string, 'period': int, 'available_periods': list<array<string, mixed>>, 'last_updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            '/usage',
            ['period' => $query->period, 'environment' => $query->environment],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
