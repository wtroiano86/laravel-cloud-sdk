<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class DeleteEnvironmentVariablesRequest extends Fields
{
    /**
     * @param  list<string>  $keys
     */
    public function __construct(
        public array $keys,
    ) {}

    public function fields(): array
    {
        return [
            'keys' => $this->keys,
        ];
    }
}
