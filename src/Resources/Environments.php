<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Environments\CreateEnvironmentRequest;
use WTroiano\Cloud\Requests\Environments\CreatePullRequestPreviewRequest;
use WTroiano\Cloud\Requests\Environments\DeleteEnvironmentVariablesRequest;
use WTroiano\Cloud\Requests\Environments\EnableEnvironmentErrorMonitoringRequest;
use WTroiano\Cloud\Requests\Environments\EnableEnvironmentInternalNetworkingRequest;
use WTroiano\Cloud\Requests\Environments\ListEnvironmentLogsQuery;
use WTroiano\Cloud\Requests\Environments\ListEnvironmentsQuery;
use WTroiano\Cloud\Requests\Environments\PurgeEnvironmentEdgeCacheRequest;
use WTroiano\Cloud\Requests\Environments\StartEnvironmentRequest;
use WTroiano\Cloud\Requests\Environments\StoreEnvironmentSecretsRequest;
use WTroiano\Cloud\Requests\Environments\StoreEnvironmentVariablesRequest;
use WTroiano\Cloud\Requests\Environments\UpdateEnvironmentErrorMonitoringRequest;
use WTroiano\Cloud\Requests\Environments\UpdateEnvironmentInternalNetworkingRequest;
use WTroiano\Cloud\Requests\Environments\UpdateEnvironmentPrimaryDomainRequest;
use WTroiano\Cloud\Requests\Environments\UpdateEnvironmentRequest;
use WTroiano\Cloud\Requests\Environments\UpdateVanityDomainRequest;
use WTroiano\Cloud\Response;

final readonly class Environments
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /applications/{application}/environments
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listEnvironments(
        string $application,
        ListEnvironmentsQuery $query = new ListEnvironmentsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/applications/'.Transport::segment($application).'/environments',
            ['filter[name]' => $query->filterName, 'filter[status]' => $query->filterStatus, 'filter[slug]' => $query->filterSlug, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /applications/{application}/environments
     *
     * @return Response<array<string, mixed>>
     */
    public function createEnvironment(
        string $application,
        CreateEnvironmentRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/applications/'.Transport::segment($application).'/environments',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /environments/{environment}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteEnvironment(
        string $environment,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}
     *
     * @param  list<'application'|'branch'|'deployments'|'currentDeployment'|'primaryDomain'|'instances'|'database'|'cache'|'buckets'|'bucketKeys'|'automation'|'websocketApplication'|'modelGatewayKey'|'secrets'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getEnvironment(
        string $environment,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /environments/{environment}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateEnvironment(
        string $environment,
        UpdateEnvironmentRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/environments/'.Transport::segment($environment),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /environments/{environment}/error-monitoring
     *
     * @return Response<null>
     */
    public function disableEnvironmentErrorMonitoring(
        string $environment,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment).'/error-monitoring',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /environments/{environment}/error-monitoring
     *
     * @return Response<array{'data': array{'enabled': bool, 'capture_request_payload': bool, 'redact_request_payload_fields': list<string>, 'redact_headers': list<string>, 'redact_command_input_fields': list<string>}}>
     */
    public function updateEnvironmentErrorMonitoring(
        string $environment,
        UpdateEnvironmentErrorMonitoringRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'enabled': bool, 'capture_request_payload': bool, 'redact_request_payload_fields': list<string>, 'redact_headers': list<string>, 'redact_command_input_fields': list<string>}}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/environments/'.Transport::segment($environment).'/error-monitoring',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/error-monitoring
     *
     * @return Response<array{'data': array{'enabled': bool, 'capture_request_payload': bool, 'redact_request_payload_fields': list<string>, 'redact_headers': list<string>, 'redact_command_input_fields': list<string>}}>
     */
    public function enableEnvironmentErrorMonitoring(
        string $environment,
        EnableEnvironmentErrorMonitoringRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'enabled': bool, 'capture_request_payload': bool, 'redact_request_payload_fields': list<string>, 'redact_headers': list<string>, 'redact_command_input_fields': list<string>}}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/error-monitoring',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /environments/{environment}/internal-networking
     *
     * @return Response<null>
     */
    public function disableEnvironmentInternalNetworking(
        string $environment,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment).'/internal-networking',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /environments/{environment}/internal-networking
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateEnvironmentInternalNetworking(
        string $environment,
        UpdateEnvironmentInternalNetworkingRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/environments/'.Transport::segment($environment).'/internal-networking',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/internal-networking
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function enableEnvironmentInternalNetworking(
        string $environment,
        EnableEnvironmentInternalNetworkingRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/internal-networking',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/logs
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'meta': array{'cursor': string, 'type': string, 'from': string, 'to': string}}>
     */
    public function listEnvironmentLogs(
        string $environment,
        ListEnvironmentLogsQuery $query,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'meta': array{'cursor': string, 'type': string, 'from': string, 'to': string}}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/logs',
            ['query' => $query->query, 'type' => $query->type, 'case_sensitive' => $query->caseSensitive, 'whole_word' => $query->wholeWord, 'instances[]' => $query->instances, 'cursor' => $query->cursor, 'from' => $query->from, 'to' => $query->to],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/metrics
     *
     * @return Response<array{'data': array{'cpu_usage': array<string, mixed>, 'memory_usage': array<string, mixed>, 'http_response_count': array<string, mixed>, 'replica_count': array<string, mixed>, 'web_workers_count': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}>
     */
    public function getEnvironmentMetrics(
        string $environment,
        ?string $period = null,
    ): Response {
        /** @var Response<array{'data': array{'cpu_usage': array<string, mixed>, 'memory_usage': array<string, mixed>, 'http_response_count': array<string, mixed>, 'replica_count': array<string, mixed>, 'web_workers_count': array<string, mixed>}, 'meta': array{'period': string, 'available_periods': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/metrics',
            ['period' => $period],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/open-pull-requests
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'meta': array{'truncated': bool, 'target_branch': string|null}}>
     */
    public function listOpenPullRequests(
        string $environment,
        ?bool $allTargetBranches = null,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'meta': array{'truncated': bool, 'target_branch': string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/open-pull-requests',
            ['all_target_branches' => $allTargetBranches],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/open-pull-requests/{number}/preview
     *
     * @return Response<array{'data': array{'number': int, 'automation_id': string, 'preview_status': string}}>
     */
    public function createPullRequestPreview(
        string $environment,
        string $number,
        CreatePullRequestPreviewRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'number': int, 'automation_id': string, 'preview_status': string}}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/open-pull-requests/'.Transport::segment($number).'/preview',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /environments/{environment}/primary-domain
     *
     * @return Response<null>
     */
    public function clearEnvironmentPrimaryDomain(
        string $environment,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment).'/primary-domain',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PUT /environments/{environment}/primary-domain
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function setEnvironmentPrimaryDomain(
        string $environment,
        UpdateEnvironmentPrimaryDomainRequest $body,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PUT',
            '/environments/'.Transport::segment($environment).'/primary-domain',
            [],
            [],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/purge-edge-cache
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function purgeEdgeCache(
        string $environment,
        PurgeEnvironmentEdgeCacheRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/purge-edge-cache',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/secrets
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function attachSecretsToEnvironment(
        string $environment,
        StoreEnvironmentSecretsRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/secrets',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /environments/{environment}/secrets/{secret}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function detachSecretFromEnvironment(
        string $environment,
        string $secret,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'DELETE',
            '/environments/'.Transport::segment($environment).'/secrets/'.Transport::segment($secret),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/start
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function startEnvironment(
        string $environment,
        StartEnvironmentRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/start',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/stop
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function stopEnvironment(
        string $environment,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/stop',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PUT /environments/{environment}/vanity-domain
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateVanityDomain(
        string $environment,
        UpdateVanityDomainRequest $body,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PUT',
            '/environments/'.Transport::segment($environment).'/vanity-domain',
            [],
            [],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/variables
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function addEnvironmentVariables(
        string $environment,
        StoreEnvironmentVariablesRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/variables',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/variables/delete
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function deleteEnvironmentVariables(
        string $environment,
        DeleteEnvironmentVariablesRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/variables/delete',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
