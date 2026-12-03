<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\WebSocketClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListWebSocketClustersQuery extends Fields
{
    /**
     * @param  list<'applications'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterType = Omitted::Value,
        public string|Omitted $filterRegion = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[type]' => $this->filterType,
            'filter[region]' => $this->filterRegion,
            'filter[status]' => $this->filterStatus,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
