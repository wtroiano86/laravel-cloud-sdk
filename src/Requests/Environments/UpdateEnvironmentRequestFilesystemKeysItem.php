<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class UpdateEnvironmentRequestFilesystemKeysItem extends Fields
{
    public function __construct(
        public string $id,
        public string $disk,
        public bool $isDefaultDisk,
    ) {}

    public function fields(): array
    {
        return [
            'id' => $this->id,
            'disk' => $this->disk,
            'is_default_disk' => $this->isDefaultDisk,
        ];
    }
}
