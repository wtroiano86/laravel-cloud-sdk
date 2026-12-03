<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings2SkipParameters extends Fields
{
    /**
     * @param  list<'http_ratelimit'|'http_request_firewall_managed'|'http_request_sbfm'>|Omitted  $phases
     * @param  list<'zoneLockdown'|'uaBlock'|'bic'|'hot'|'securityLevel'|'rateLimit'|'waf'>|Omitted  $products
     */
    public function __construct(
        public bool|Omitted $skipCurrentRuleset = Omitted::Value,
        public array|Omitted $phases = Omitted::Value,
        public array|Omitted $products = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'skip_current_ruleset' => $this->skipCurrentRuleset,
            'phases' => $this->phases,
            'products' => $this->products,
        ];
    }
}
