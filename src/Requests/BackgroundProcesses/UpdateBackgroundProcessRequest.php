<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\BackgroundProcesses;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateBackgroundProcessRequest extends Fields
{
    /**
     * @param  'worker'|'custom'|Omitted  $type
     */
    public function __construct(
        public string|Omitted $type = Omitted::Value,
        public int|Omitted $processes = Omitted::Value,
        public string|Omitted $command = Omitted::Value,
        public UpdateBackgroundProcessRequestConfig|Omitted $config = Omitted::Value,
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
