<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\BucketKeys;

use WTroiano\Cloud\Fields;

final readonly class StoreFilesystemKeyRequest extends Fields
{
    /**
     * @param  'read_write'|'read_only'  $permission
     */
    public function __construct(
        public string $name,
        public string $permission,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'permission' => $this->permission,
        ];
    }
}
