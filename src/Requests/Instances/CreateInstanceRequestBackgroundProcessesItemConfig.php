<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateInstanceRequestBackgroundProcessesItemConfig extends Fields
{
    public function __construct(
        public string|Omitted $connection = Omitted::Value,
        public string|Omitted $queue = Omitted::Value,
        public int|Omitted $tries = Omitted::Value,
        public int|Omitted $backoff = Omitted::Value,
        public int|Omitted $sleep = Omitted::Value,
        public int|Omitted $rest = Omitted::Value,
        public int|Omitted $timeout = Omitted::Value,
        public bool|Omitted $force = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'connection' => $this->connection,
            'queue' => $this->queue,
            'tries' => $this->tries,
            'backoff' => $this->backoff,
            'sleep' => $this->sleep,
            'rest' => $this->rest,
            'timeout' => $this->timeout,
            'force' => $this->force,
        ];
    }
}
