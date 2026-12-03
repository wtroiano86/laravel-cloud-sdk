<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Domains;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListDomainsQuery extends Fields
{
    /**
     * @param  list<'environment'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterHostnameStatus = Omitted::Value,
        public string|Omitted $filterSslStatus = Omitted::Value,
        public string|Omitted $filterOriginStatus = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[hostname_status]' => $this->filterHostnameStatus,
            'filter[ssl_status]' => $this->filterSslStatus,
            'filter[origin_status]' => $this->filterOriginStatus,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
