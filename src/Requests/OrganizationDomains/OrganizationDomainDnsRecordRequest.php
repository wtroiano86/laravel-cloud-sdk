<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\OrganizationDomains;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class OrganizationDomainDnsRecordRequest extends Fields
{
    /**
     * @param  'A'|'AAAA'|'CNAME'|'TXT'|'MX'|'SRV'|'CAA'  $type
     */
    public function __construct(
        public string $type,
        public string $name,
        public string $value,
        public int|null|Omitted $ttl = Omitted::Value,
        public int|null|Omitted $priority = Omitted::Value,
        public int|null|Omitted $weight = Omitted::Value,
        public int|null|Omitted $port = Omitted::Value,
        public string|null|Omitted $tag = Omitted::Value,
        public string|null|Omitted $flags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'name' => $this->name,
            'value' => $this->value,
            'ttl' => $this->ttl,
            'priority' => $this->priority,
            'weight' => $this->weight,
            'port' => $this->port,
            'tag' => $this->tag,
            'flags' => $this->flags,
        ];
    }
}
