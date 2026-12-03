<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListDatabaseClustersQuery extends Fields
{
    /**
     * @param  list<'databases'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterType = Omitted::Value,
        public string|Omitted $filterRegion = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[type]' => $this->filterType,
            'filter[region]' => $this->filterRegion,
            'filter[status]' => $this->filterStatus,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
