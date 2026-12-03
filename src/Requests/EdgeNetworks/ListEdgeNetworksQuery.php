<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListEdgeNetworksQuery extends Fields
{
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterDomain = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[domain]' => $this->filterDomain,
            'filter[status]' => $this->filterStatus,
            'page' => $this->page,
        ];
    }
}
