<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Deployments\ListDeploymentsQuery;
use WTroiano\Cloud\Requests\Deployments\ListQueuedDeploymentsQuery;
use WTroiano\Cloud\Response;

final readonly class Deployments
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /deployments/{deployment}
     *
     * @param  list<'environment'|'initiator'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getDeployment(
        string $deployment,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/deployments/'.Transport::segment($deployment),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /deployments/{deployment}/logs
     *
     * @return Response<array{'data': array{'build': array<string, mixed>, 'deploy': array<string, mixed>}, 'meta': array{'deployment_status': string}}>
     */
    public function getDeploymentLogs(
        string $deployment,
    ): Response {
        /** @var Response<array{'data': array{'build': array<string, mixed>, 'deploy': array<string, mixed>}, 'meta': array{'deployment_status': string}}> $response */
        $response = $this->transport->request(
            'GET',
            '/deployments/'.Transport::segment($deployment).'/logs',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/deployments
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listDeployments(
        string $environment,
        ListDeploymentsQuery $query = new ListDeploymentsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/deployments',
            ['filter[status]' => $query->filterStatus, 'filter[branch_name]' => $query->filterBranchName, 'filter[commit_hash]' => $query->filterCommitHash, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/deployments
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}|array<string, mixed>|array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function initiateDeployment(
        string $environment,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}|array<string, mixed>|array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/deployments',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/queued-deployments
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listQueuedDeployments(
        string $environment,
        ListQueuedDeploymentsQuery $query = new ListQueuedDeploymentsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/queued-deployments',
            ['filter[status]' => $query->filterStatus, 'filter[commit_hash]' => $query->filterCommitHash, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /queued-deployments/{queuedDeployment}
     *
     * @param  list<'environment'|'initiator'|'deployment'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getQueuedDeployment(
        string $queuedDeployment,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/queued-deployments/'.Transport::segment($queuedDeployment),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }
}
