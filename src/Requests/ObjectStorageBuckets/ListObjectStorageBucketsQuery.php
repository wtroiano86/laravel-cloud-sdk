<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ObjectStorageBuckets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListObjectStorageBucketsQuery extends Fields
{
    /**
     * @param  list<'keys'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterType = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public string|Omitted $filterVisibility = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[type]' => $this->filterType,
            'filter[status]' => $this->filterStatus,
            'filter[visibility]' => $this->filterVisibility,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
