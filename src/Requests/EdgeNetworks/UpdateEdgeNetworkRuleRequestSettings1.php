<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings1 extends Fields
{
    /**
     * @param  'set_cache_settings'  $action
     * @param  'respect_origin'|'bypass_by_default'|'override_origin'  $edgeTtlMode
     * @param  'respect_origin'|'bypass'|'override_origin'  $browserTtlMode
     * @param  list<UpdateEdgeNetworkRuleRequestSettings1CriteriaGroupsItem>  $criteriaGroups
     */
    public function __construct(
        public string $action,
        public bool $cache,
        public string $edgeTtlMode,
        public string $browserTtlMode,
        public bool $respectStrongEtags,
        public bool $serveStale,
        public bool $originErrorPagePassthru,
        public array $criteriaGroups,
        public int|null|Omitted $edgeTtl = Omitted::Value,
        public int|null|Omitted $browserTtl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'action' => $this->action,
            'cache' => $this->cache,
            'edge_ttl_mode' => $this->edgeTtlMode,
            'browser_ttl_mode' => $this->browserTtlMode,
            'respect_strong_etags' => $this->respectStrongEtags,
            'serve_stale' => $this->serveStale,
            'origin_error_page_passthru' => $this->originErrorPagePassthru,
            'criteria_groups' => $this->criteriaGroups,
            'edge_ttl' => $this->edgeTtl,
            'browser_ttl' => $this->browserTtl,
        ];
    }
}
