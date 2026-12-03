<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Webhooks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateWebhookEndpointRequest extends Fields
{
    /**
     * @param  list<'deployment.live'|'deployment.succeeded'|'deployment.failed'|'deployment.post_deploy_failed'>|Omitted  $events
     */
    public function __construct(
        public string|Omitted $url = Omitted::Value,
        public array|Omitted $events = Omitted::Value,
        public bool|Omitted $enabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'url' => $this->url,
            'events' => $this->events,
            'enabled' => $this->enabled,
        ];
    }
}
