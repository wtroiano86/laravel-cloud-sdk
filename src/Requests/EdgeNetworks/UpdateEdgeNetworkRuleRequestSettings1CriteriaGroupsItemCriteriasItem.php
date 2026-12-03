<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings1CriteriaGroupsItemCriteriasItem extends Fields
{
    /**
     * @param  'value'|'array'|'boolean'|'key_value'|'key_array'  $criteria
     * @param  'as_num'|'bot_score'|'cookie'|'cookie_value'|'file_extension'|'header'|'hostname'|'referer'|'ssl_https'|'uri'|'uri_full'|'uri_path'|'uri_query_string'|'user_agent'|'verified_bot'|'x_forwarded_for'  $field
     * @param  'equals'|'not_equals'|'greater_than'|'less_than'|'greater_than_or_equal'|'less_than_or_equal'|'in'|'not_in'|'wildcard'|'strict_wildcard'|'contains'|'not_contains'|'matches'|'not_matches'|'start_with'|'not_start_with'|'end_with'|'not_end_with'|'exists'|'not_exists'|'none'  $operator
     */
    public function __construct(
        public string $criteria,
        public string $field,
        public string $operator,
        public string|Omitted $key = Omitted::Value,
        public mixed $value = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'criteria' => $this->criteria,
            'field' => $this->field,
            'operator' => $this->operator,
            'key' => $this->key,
            'value' => $this->value,
        ];
    }
}
