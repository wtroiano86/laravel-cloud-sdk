<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;

final readonly class UpdateEdgeNetworkRuleRequestSettings1CriteriaGroupsItem extends Fields
{
    /**
     * @param  list<UpdateEdgeNetworkRuleRequestSettings1CriteriaGroupsItemCriteriasItem>  $criterias
     */
    public function __construct(
        public array $criterias,
    ) {}

    public function fields(): array
    {
        return [
            'criterias' => $this->criterias,
        ];
    }
}
