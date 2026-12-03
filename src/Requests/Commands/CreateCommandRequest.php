<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Commands;

use WTroiano\Cloud\Fields;

final readonly class CreateCommandRequest extends Fields
{
    public function __construct(
        public string $command,
    ) {}

    public function fields(): array
    {
        return [
            'command' => $this->command,
        ];
    }
}
