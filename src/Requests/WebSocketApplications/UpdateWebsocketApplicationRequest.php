<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\WebSocketApplications;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateWebsocketApplicationRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedOrigins
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $allowedOrigins = Omitted::Value,
        public int|Omitted $pingInterval = Omitted::Value,
        public int|Omitted $activityTimeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'allowed_origins' => $this->allowedOrigins,
            'ping_interval' => $this->pingInterval,
            'activity_timeout' => $this->activityTimeout,
        ];
    }
}
