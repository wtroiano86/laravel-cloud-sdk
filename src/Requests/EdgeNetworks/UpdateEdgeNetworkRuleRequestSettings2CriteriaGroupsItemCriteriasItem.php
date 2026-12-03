<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\EdgeNetworks;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEdgeNetworkRuleRequestSettings2CriteriaGroupsItemCriteriasItem extends Fields
{
    /**
     * @param  'value'|'array'|'boolean'|'key_value'|'key_array'  $criteria
     * @param  'as_num'|'authentication_detected'|'body'|'body_size'|'bot_detection_ids'|'bot_score'|'client_certificate_verified'|'continent'|'cookie'|'cookie_value'|'country'|'environment'|'header'|'hostname'|'http_version'|'ip_source_address'|'ja4_fingerprint'|'json_string'|'known_bots'|'mime_type'|'password_leaked'|'referer'|'request_method'|'serves_static_resource'|'similar_password_leaked'|'ssl_https'|'uri'|'uri_full'|'uri_path'|'uri_query_string'|'user_agent'|'username_and_password_leaked'|'username_leaked'|'verified_bot'|'verified_bot_category'|'waf_attack_score'|'waf_rce_attack_score'|'waf_sqli_attack_score'|'waf_xss_attack_score'|'x_forwarded_for'  $field
     * @param  'equals'|'not_equals'|'greater_than'|'less_than'|'greater_than_or_equal'|'less_than_or_equal'|'in'|'not_in'|'none'|'contains'|'not_contains'|'matches'|'not_matches'|'start_with'|'not_start_with'|'end_with'|'not_end_with'|'wildcard'|'strict_wildcard'|'exists'|'not_exists'  $operator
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
