<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseUsers;

use WTroiano\Cloud\Fields;

final readonly class UpdateDatabaseUserRequest extends Fields
{
    /**
     * @param  'read_write'|'read_only'  $type
     * @param  list<string>  $databases
     */
    public function __construct(
        public string $type,
        public array $databases,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'databases' => $this->databases,
        ];
    }
}
