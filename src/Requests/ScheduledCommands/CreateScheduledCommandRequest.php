<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ScheduledCommands;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateScheduledCommandRequest extends Fields
{
    public function __construct(
        public string $command,
        public string $schedule,
        public string|null|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'command' => $this->command,
            'schedule' => $this->schedule,
            'name' => $this->name,
        ];
    }
}
