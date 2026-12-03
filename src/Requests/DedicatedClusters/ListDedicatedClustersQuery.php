<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DedicatedClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListDedicatedClustersQuery extends Fields
{
    public function __construct(
        public string|Omitted $filterRegion = Omitted::Value,
        public string|Omitted $filterType = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[region]' => $this->filterRegion,
            'filter[type]' => $this->filterType,
            'filter[status]' => $this->filterStatus,
            'page' => $this->page,
        ];
    }
}
