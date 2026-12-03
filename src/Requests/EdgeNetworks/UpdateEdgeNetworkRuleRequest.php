<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequest extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|null|Omitted $description = Omitted::Value,
        public bool|Omitted $isActive = Omitted::Value,
        public UpdateEdgeNetworkRuleRequestSettings0|UpdateEdgeNetworkRuleRequestSettings1|UpdateEdgeNetworkRuleRequestSettings2|Omitted $settings = Omitted::Value,
        public UpdateEdgeNetworkRuleRequestPosition|Omitted $position = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'settings' => $this->settings,
            'position' => $this->position,
        ];
    }
}
