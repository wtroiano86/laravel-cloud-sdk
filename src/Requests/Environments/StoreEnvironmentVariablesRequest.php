<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class StoreEnvironmentVariablesRequest extends Fields
{
    /**
     * @param  'append'|'set'  $method
     * @param  list<StoreEnvironmentVariablesRequestVariablesItem>  $variables
     */
    public function __construct(
        public string $method,
        public array $variables,
    ) {}

    public function fields(): array
    {
        return [
            'method' => $this->method,
            'variables' => $this->variables,
        ];
    }
}
