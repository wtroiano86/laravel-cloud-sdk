<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings2 extends Fields
{
    /**
     * @param  'block'|'managed_challenge'|'challenge'|'js_challenge'|'log'|'skip'  $action
     * @param  list<UpdateEdgeNetworkRuleRequestSettings2CriteriaGroupsItem>  $criteriaGroups
     */
    public function __construct(
        public string $action,
        public array $criteriaGroups,
        public UpdateEdgeNetworkRuleRequestSettings2SkipParameters|Omitted $skipParameters = Omitted::Value,
        public UpdateEdgeNetworkRuleRequestSettings2BlockParameters|Omitted $blockParameters = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'action' => $this->action,
            'criteria_groups' => $this->criteriaGroups,
            'skip_parameters' => $this->skipParameters,
            'block_parameters' => $this->blockParameters,
        ];
    }
}
