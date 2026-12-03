<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Applications;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListApplicationsQuery extends Fields
{
    /**
     * @param  list<'organization'|'environments'|'defaultEnvironment'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterRegion = Omitted::Value,
        public string|Omitted $filterSlug = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[region]' => $this->filterRegion,
            'filter[slug]' => $this->filterSlug,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
