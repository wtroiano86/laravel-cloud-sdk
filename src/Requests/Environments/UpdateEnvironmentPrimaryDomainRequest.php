<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class UpdateEnvironmentPrimaryDomainRequest extends Fields
{
    public function __construct(
        public string $domainId,
    ) {}

    public function fields(): array
    {
        return [
            'domain_id' => $this->domainId,
        ];
    }
}
