<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Instances\CreateInstanceRequest;
use WTroiano\Cloud\Requests\Instances\DeleteManagedQueueFailedJobsQuery;
use WTroiano\Cloud\Requests\Instances\ListInstancesQuery;
use WTroiano\Cloud\Requests\Instances\UpdateInstanceRequest;
use WTroiano\Cloud\Response;

final readonly class Instances
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /environments/{environment}/instances
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listInstances(
        string $environment,
        ListInstancesQuery $query = new ListInstancesQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/instances',
            ['filter[name]' => $query->filterName, 'filter[type]' => $query->filterType, 'filter[size]' => $query->filterSize, 'filter[scaling_type]' => $query->filterScalingType, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/instances
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function createInstance(
        string $environment,
        CreateInstanceRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/instances',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * GET /instances/sizes
     *
     * @return Response<array{'data': array{'general': list<array<string, mixed>>, 'managed_queue': list<array<string, mixed>>}}>
     */
    public function listInstanceSizes(

    ): Response {
        /** @var Response<array{'data': array{'general': list<array<string, mixed>>, 'managed_queue': list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            '/instances/sizes',
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /instances/{instance}
     *
     * @return Response<null>
     */
    public function deleteInstance(
        string $instance,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/instances/'.Transport::segment($instance),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /instances/{instance}
     *
     * @param  list<'environment'|'backgroundProcesses'|'scheduledCommands'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getInstance(
        string $instance,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/instances/'.Transport::segment($instance),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PATCH /instances/{instance}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateInstance(
        string $instance,
        UpdateInstanceRequest|Omitted $body = Omitted::Value,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PATCH',
            '/instances/'.Transport::segment($instance),
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * POST /instances/{instance}/default
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string>
     */
    public function setTheDefaultManagedQueue(
        string $instance,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string> $response */
        $response = $this->transport->request(
            'POST',
            '/instances/'.Transport::segment($instance).'/default',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /instances/{instance}/failed-jobs
     *
     * @return Response<string>
     */
    public function deleteManagedQueueFailedJobs(
        string $instance,
        DeleteManagedQueueFailedJobsQuery $query = new DeleteManagedQueueFailedJobsQuery(),
    ): Response {
        /** @var Response<string> $response */
        $response = $this->transport->request(
            'DELETE',
            '/instances/'.Transport::segment($instance).'/failed-jobs',
            ['jobIds' => $query->jobIds, 'failedBefore' => $query->failedBefore],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /instances/{instance}/failed-jobs
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}>
     */
    public function listManagedQueueFailedJobs(
        string $instance,
        ?int $page = null,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            '/instances/'.Transport::segment($instance).'/failed-jobs',
            ['page' => $page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * DELETE /instances/{instance}/failed-jobs/{jobId}
     *
     * @return Response<string>
     */
    public function deleteAManagedQueueFailedJob(
        string $instance,
        string $jobId,
    ): Response {
        /** @var Response<string> $response */
        $response = $this->transport->request(
            'DELETE',
            '/instances/'.Transport::segment($instance).'/failed-jobs/'.Transport::segment($jobId),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /instances/{instance}/failed-jobs/{jobId}/retry
     *
     * @return Response<array<string, mixed>|string>
     */
    public function retryAManagedQueueFailedJob(
        string $instance,
        string $jobId,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>|string> $response */
        $response = $this->transport->request(
            'POST',
            '/instances/'.Transport::segment($instance).'/failed-jobs/'.Transport::segment($jobId).'/retry',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /instances/{instance}/pause
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string>
     */
    public function pauseAManagedQueue(
        string $instance,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string> $response */
        $response = $this->transport->request(
            'POST',
            '/instances/'.Transport::segment($instance).'/pause',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /instances/{instance}/purge
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string>
     */
    public function purgeAManagedQueue(
        string $instance,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string> $response */
        $response = $this->transport->request(
            'POST',
            '/instances/'.Transport::segment($instance).'/purge',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /instances/{instance}/resume
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string>
     */
    public function resumeAManagedQueue(
        string $instance,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}|string> $response */
        $response = $this->transport->request(
            'POST',
            '/instances/'.Transport::segment($instance).'/resume',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            Omitted::Value,
        );

        return $response;
    }
}
