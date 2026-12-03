<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;

final readonly class StoreEnvironmentSecretsRequest extends Fields
{
    /**
     * @param  list<string>  $secrets
     */
    public function __construct(
        public array $secrets,
    ) {}

    public function fields(): array
    {
        return [
            'secrets' => $this->secrets,
        ];
    }
}
