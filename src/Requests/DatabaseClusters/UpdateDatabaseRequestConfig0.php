<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;

final readonly class UpdateDatabaseRequestConfig0 extends Fields
{
    public function __construct(
        public float $cuMin,
        public float $cuMax,
        public int $suspendSeconds,
        public int $retentionDays,
    ) {}

    public function fields(): array
    {
        return [
            'cu_min' => $this->cuMin,
            'cu_max' => $this->cuMax,
            'suspend_seconds' => $this->suspendSeconds,
            'retention_days' => $this->retentionDays,
        ];
    }
}
