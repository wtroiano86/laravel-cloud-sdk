<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings0 extends Fields
{
    /**
     * @param  'block'|'managed_challenge'|'js_challenge'  $action
     * @param  list<UpdateEdgeNetworkRuleRequestSettings0CriteriaGroupsItem>  $criteriaGroups
     * @param  'visitor'|'asn'|'user_agent'|'header'|Omitted  $countingKey
     */
    public function __construct(
        public int $requestsPerPeriod,
        public int $period,
        public string $action,
        public bool $throttles,
        public array $criteriaGroups,
        public int|Omitted $actionDuration = Omitted::Value,
        public string|Omitted $countingKey = Omitted::Value,
        public string|null|Omitted $countingHeader = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'requests_per_period' => $this->requestsPerPeriod,
            'period' => $this->period,
            'action' => $this->action,
            'throttles' => $this->throttles,
            'criteria_groups' => $this->criteriaGroups,
            'action_duration' => $this->actionDuration,
            'counting_key' => $this->countingKey,
            'counting_header' => $this->countingHeader,
        ];
    }
}
