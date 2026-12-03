<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StartEnvironmentRequest extends Fields
{
    public function __construct(
        public bool|null|Omitted $redeploy = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'redeploy' => $this->redeploy,
        ];
    }
}
