<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ModelGateway;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListModelGatewayModelsQuery extends Fields
{
    public function __construct(
        public string|null|Omitted $filterName = Omitted::Value,
        public string|null|Omitted $filterId = Omitted::Value,
        public string|null|Omitted $filterProvider = Omitted::Value,
        public string|null|Omitted $filterFormat = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[id]' => $this->filterId,
            'filter[provider]' => $this->filterProvider,
            'filter[format]' => $this->filterFormat,
            'page' => $this->page,
        ];
    }
}
