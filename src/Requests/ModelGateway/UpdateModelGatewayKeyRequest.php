<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ModelGateway;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateModelGatewayKeyRequest extends Fields
{
    /**
     * @param  'internal'|'external'|Omitted  $accessLevel
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $accessLevel = Omitted::Value,
        public int|null|Omitted $budgetCents = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'access_level' => $this->accessLevel,
            'budget_cents' => $this->budgetCents,
        ];
    }
}
