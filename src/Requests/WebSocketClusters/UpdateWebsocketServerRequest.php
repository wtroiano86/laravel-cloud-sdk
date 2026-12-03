<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\WebSocketClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateWebsocketServerRequest extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public int|Omitted $maxConnections = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'max_connections' => $this->maxConnections,
        ];
    }
}
