<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\Commands\CreateCommandRequest;
use WTroiano\Cloud\Requests\Commands\ListCommandsQuery;
use WTroiano\Cloud\Response;

final readonly class Commands
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /commands/{command}
     *
     * @param  list<'environment'|'deployment'|'initiator'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getCommand(
        string $command,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/commands/'.Transport::segment($command),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /environments/{environment}/commands
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listCommands(
        string $environment,
        ListCommandsQuery $query = new ListCommandsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/environments/'.Transport::segment($environment).'/commands',
            ['filter[status]' => $query->filterStatus, 'filter[command]' => $query->filterCommand, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /environments/{environment}/commands
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function runCommand(
        string $environment,
        CreateCommandRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>, 'links': array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            '/environments/'.Transport::segment($environment).'/commands',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }
}
