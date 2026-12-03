<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateInstanceRequestProbesReadiness extends Fields
{
    public function __construct(
        public string|null|Omitted $path = Omitted::Value,
        public int|null|Omitted $port = Omitted::Value,
        public int|null|Omitted $delay = Omitted::Value,
        public int|null|Omitted $interval = Omitted::Value,
        public int|null|Omitted $timeout = Omitted::Value,
        public int|null|Omitted $tries = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'port' => $this->port,
            'delay' => $this->delay,
            'interval' => $this->interval,
            'timeout' => $this->timeout,
            'tries' => $this->tries,
        ];
    }
}
