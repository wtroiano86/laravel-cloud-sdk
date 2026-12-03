<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ModelGateway;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListModelGatewayKeysQuery extends Fields
{
    /**
     * @param  list<'name'|'-name'|'created_at'|'-created_at'>|Omitted  $sort
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public array|Omitted $sort = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'sort' => $this->sort,
            'page' => $this->page,
        ];
    }
}
