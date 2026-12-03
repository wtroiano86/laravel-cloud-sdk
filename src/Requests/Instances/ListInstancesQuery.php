<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListInstancesQuery extends Fields
{
    /**
     * @param  list<'environment'|'backgroundProcesses'|'scheduledCommands'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterType = Omitted::Value,
        public string|Omitted $filterSize = Omitted::Value,
        public string|Omitted $filterScalingType = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[type]' => $this->filterType,
            'filter[size]' => $this->filterSize,
            'filter[scaling_type]' => $this->filterScalingType,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
