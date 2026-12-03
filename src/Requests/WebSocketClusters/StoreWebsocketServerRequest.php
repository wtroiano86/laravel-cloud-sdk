<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\WebSocketClusters;

use WTroiano\Cloud\Fields;

final readonly class StoreWebsocketServerRequest extends Fields
{
    /**
     * @param  'reverb'  $type
     * @param  'us-east-1'|'us-east-2'|'ca-central-1'|'eu-central-1'|'eu-west-1'|'eu-west-2'|'eu-west-3'|'me-central-1'|'ap-southeast-1'|'ap-southeast-2'|'ap-northeast-1'  $region
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $region,
        public int $maxConnections,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'region' => $this->region,
            'max_connections' => $this->maxConnections,
        ];
    }
}
