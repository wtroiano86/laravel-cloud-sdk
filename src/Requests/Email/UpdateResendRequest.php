<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Email;

use WTroiano\Cloud\Fields;

final readonly class UpdateResendRequest extends Fields
{
    public function __construct(
        public string $fromAddress,
        public string $fromName,
    ) {}

    public function fields(): array
    {
        return [
            'from_address' => $this->fromAddress,
            'from_name' => $this->fromName,
        ];
    }
}
