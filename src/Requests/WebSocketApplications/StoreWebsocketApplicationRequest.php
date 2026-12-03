<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\WebSocketApplications;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreWebsocketApplicationRequest extends Fields
{
    /**
     * @param  list<string>|null|Omitted  $allowedOrigins
     */
    public function __construct(
        public string $name,
        public array|null|Omitted $allowedOrigins = Omitted::Value,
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
