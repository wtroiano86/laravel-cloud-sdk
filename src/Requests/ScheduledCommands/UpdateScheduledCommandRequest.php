<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ScheduledCommands;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateScheduledCommandRequest extends Fields
{
    public function __construct(
        public string|null|Omitted $name = Omitted::Value,
        public string|Omitted $command = Omitted::Value,
        public string|Omitted $schedule = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'command' => $this->command,
            'schedule' => $this->schedule,
        ];
    }
}
