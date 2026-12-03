<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Usage;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class GetUsageQuery extends Fields
{
    public function __construct(
        public int|null|Omitted $period = Omitted::Value,
        public string|null|Omitted $environment = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'period' => $this->period,
            'environment' => $this->environment,
        ];
    }
}
