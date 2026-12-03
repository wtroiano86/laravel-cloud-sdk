<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreEdgeNetworkRuleRequest extends Fields
{
    public function __construct(
        public string $name,
        public StoreEdgeNetworkRuleRequestSettings0|StoreEdgeNetworkRuleRequestSettings1|StoreEdgeNetworkRuleRequestSettings2 $settings,
        public string|null|Omitted $description = Omitted::Value,
        public StoreEdgeNetworkRuleRequestPosition|Omitted $position = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'settings' => $this->settings,
            'description' => $this->description,
            'position' => $this->position,
        ];
    }
}
