<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class UpdateEnvironmentRequestResponseHeadersHsts extends Fields
{
    public function __construct(
        public ?float $maxAge,
        public bool $includeSubdomains,
        public bool $preload,
    ) {}

    public function fields(): array
    {
        return [
            'max_age' => $this->maxAge,
            'include_subdomains' => $this->includeSubdomains,
            'preload' => $this->preload,
        ];
    }
}
