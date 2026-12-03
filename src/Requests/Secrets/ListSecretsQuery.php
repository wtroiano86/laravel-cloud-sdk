<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Secrets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListSecretsQuery extends Fields
{
    /**
     * @param  list<'key'|'-key'|'created_at'|'-created_at'>|Omitted  $sort
     * @param  list<'environments'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterKey = Omitted::Value,
        public array|Omitted $sort = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[key]' => $this->filterKey,
            'sort' => $this->sort,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
