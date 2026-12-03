<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings2BlockParameters extends Fields
{
    /**
     * @param  'default'|'html'|'text'|'json'|'xml'|Omitted  $responseType
     */
    public function __construct(
        public string|Omitted $responseType = Omitted::Value,
        public int|Omitted $statusCode = Omitted::Value,
        public string|Omitted $content = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'response_type' => $this->responseType,
            'status_code' => $this->statusCode,
            'content' => $this->content,
        ];
    }
}
