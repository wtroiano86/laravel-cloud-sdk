<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Databases;

use WTroiano\Cloud\Fields;

final readonly class StoreDatabaseSchemaRequest extends Fields
{
    public function __construct(
        public string $name,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
