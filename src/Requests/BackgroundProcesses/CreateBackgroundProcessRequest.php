<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\BackgroundProcesses;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateBackgroundProcessRequest extends Fields
{
    /**
     * @param  'worker'|'custom'  $type
     */
    public function __construct(
        public string $type,
        public int $processes,
        public string|Omitted $command = Omitted::Value,
        public CreateBackgroundProcessRequestConfig|Omitted $config = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'processes' => $this->processes,
            'command' => $this->command,
            'config' => $this->config,
        ];
    }
}
