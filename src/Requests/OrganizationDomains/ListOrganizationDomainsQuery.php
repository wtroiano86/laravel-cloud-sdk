<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\OrganizationDomains;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListOrganizationDomainsQuery extends Fields
{
    /**
     * @param  list<'dnsRecords'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
