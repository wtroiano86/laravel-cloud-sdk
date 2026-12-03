<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestPosition extends Fields
{
    public function __construct(
        public string|Omitted $before = Omitted::Value,
        public string|Omitted $after = Omitted::Value,
        public int|Omitted $index = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'before' => $this->before,
            'after' => $this->after,
            'index' => $this->index,
        ];
    }
}
