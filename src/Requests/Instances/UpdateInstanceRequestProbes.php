<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateInstanceRequestProbes extends Fields
{
    public function __construct(
        public UpdateInstanceRequestProbesStartup|null|Omitted $startup = Omitted::Value,
        public UpdateInstanceRequestProbesReadiness|null|Omitted $readiness = Omitted::Value,
        public UpdateInstanceRequestProbesLiveness|null|Omitted $liveness = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'startup' => $this->startup,
            'readiness' => $this->readiness,
            'liveness' => $this->liveness,
        ];
    }
}
