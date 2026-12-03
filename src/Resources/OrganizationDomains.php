<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Requests\OrganizationDomains\ListDNSRecordsQuery;
use WTroiano\Cloud\Requests\OrganizationDomains\ListOrganizationDomainsQuery;
use WTroiano\Cloud\Requests\OrganizationDomains\OrganizationDomainDnsRecordRequest;
use WTroiano\Cloud\Response;

final readonly class OrganizationDomains
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /organization-domains
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listOrganizationDomains(
        ListOrganizationDomainsQuery $query = new ListOrganizationDomainsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/organization-domains',
            ['filter[name]' => $query->filterName, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /organization-domains/{organizationDomain}
     *
     * @param  list<'dnsRecords'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getAnOrganizationDomain(
        string $organizationDomain,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/organization-domains/'.Transport::segment($organizationDomain),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /organization-domains/{organizationDomain}/dns-records
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}>
     */
    public function listDNSRecords(
        string $organizationDomain,
        ListDNSRecordsQuery $query = new ListDNSRecordsQuery(),
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'links': array{'first'?: string, 'last'?: string, 'prev'?: string, 'next'?: string}, 'meta': array{'current_page': int, 'from': int|null, 'last_page': int, 'links': list<array<string, mixed>>, 'path': string|null, 'per_page': int, 'to': int|null, 'total': int}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/organization-domains/'.Transport::segment($organizationDomain).'/dns-records',
            ['filter[name]' => $query->filterName, 'filter[type]' => $query->filterType, 'include' => is_array($query->include) ? implode(',', $query->include) : null, 'page' => $query->page],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * POST /organization-domains/{organizationDomain}/dns-records
     *
     * @return Response<array<string, mixed>>
     */
    public function createADNSRecord(
        string $organizationDomain,
        OrganizationDomainDnsRecordRequest $body,
        ?string $idempotencyKey = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            '/organization-domains/'.Transport::segment($organizationDomain).'/dns-records',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
        );

        return $response;
    }

    /**
     * DELETE /organization-domains/{organizationDomain}/dns-records/{dnsRecord}
     *
     * @return Response<null>
     */
    public function deleteADNSRecord(
        string $organizationDomain,
        string $dnsRecord,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            '/organization-domains/'.Transport::segment($organizationDomain).'/dns-records/'.Transport::segment($dnsRecord),
            [],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * GET /organization-domains/{organizationDomain}/dns-records/{dnsRecord}
     *
     * @param  list<'domain'>|null  $include
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function getADNSRecord(
        string $organizationDomain,
        string $dnsRecord,
        ?array $include = null,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            '/organization-domains/'.Transport::segment($organizationDomain).'/dns-records/'.Transport::segment($dnsRecord),
            ['include' => is_array($include) ? implode(',', $include) : null],
            [],
            Omitted::Value,
        );

        return $response;
    }

    /**
     * PUT /organization-domains/{organizationDomain}/dns-records/{dnsRecord}
     *
     * @return Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}>
     */
    public function updateADNSRecord(
        string $organizationDomain,
        string $dnsRecord,
        OrganizationDomainDnsRecordRequest $body,
    ): Response {
        /** @var Response<array{'data': array{'id': string, 'type': string, 'attributes'?: array<string, mixed>, 'relationships'?: array<string, mixed>}, 'included'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PUT',
            '/organization-domains/'.Transport::segment($organizationDomain).'/dns-records/'.Transport::segment($dnsRecord),
            [],
            [],
            $body,
        );

        return $response;
    }
}
