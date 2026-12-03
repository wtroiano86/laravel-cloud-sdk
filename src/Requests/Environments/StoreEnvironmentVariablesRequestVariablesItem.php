<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class StoreEnvironmentVariablesRequestVariablesItem extends Fields
{
    public function __construct(
        public string $key,
        public string $value,
    ) {}

    public function fields(): array
    {
        return [
            'key' => $this->key,
            'value' => $this->value,
        ];
    }
}
