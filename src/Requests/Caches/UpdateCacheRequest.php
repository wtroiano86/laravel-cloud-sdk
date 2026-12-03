<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Caches;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateCacheRequest extends Fields
{
    /**
     * @param  '250mb'|'1gb'|'2.5gb'|'5gb'|'12gb'|'50gb'|'100gb'|'500gb'|'valkey-flex-250mb'|'valkey-flex-1gb'|'valkey-flex-2.5gb'|'valkey-pro.250mb'|'valkey-pro.1gb'|'valkey-pro.2.5gb'|'valkey-pro.5gb'|'valkey-pro.12gb'|'valkey-pro.25gb'|'valkey-pro.50gb'|'elasticache.cache.r7g.large'|'elasticache.cache.r7g.xlarge'|'elasticache.cache.r7g.2xlarge'|'elasticache.cache.r7g.4xlarge'|'elasticache.cache.r7g.8xlarge'|'elasticache.cache.r7g.12xlarge'|'elasticache.cache.r7g.16xlarge'|'elasticache.cache.c7gn.large'|'elasticache.cache.c7gn.xlarge'|'elasticache.cache.c7gn.2xlarge'|'elasticache.cache.c7gn.4xlarge'|'elasticache.cache.c7gn.8xlarge'|'elasticache.cache.c7gn.12xlarge'|'elasticache.cache.c7gn.16xlarge'|'elasticache.cache.t4g.micro'|'elasticache.cache.t4g.small'|'elasticache.cache.t4g.medium'|'elasticache.cache.m7g.large'|'elasticache.cache.m7g.xlarge'|'elasticache.cache.m7g.2xlarge'|'elasticache.cache.m7g.4xlarge'|'elasticache.cache.m7g.8xlarge'|'elasticache.cache.m7g.12xlarge'|'elasticache.cache.m7g.16xlarge'|'elasticache.cache.m8g.large'|'elasticache.cache.m8g.xlarge'|'elasticache.cache.m8g.2xlarge'|'elasticache.cache.m8g.4xlarge'|'elasticache.cache.m8g.8xlarge'|'elasticache.cache.m8g.12xlarge'|'elasticache.cache.m8g.16xlarge'|'elasticache.cache.r8g.large'|'elasticache.cache.r8g.xlarge'|'elasticache.cache.r8g.2xlarge'|'elasticache.cache.r8g.4xlarge'|'elasticache.cache.r8g.8xlarge'|'elasticache.cache.r8g.12xlarge'|'elasticache.cache.r8g.16xlarge'|'elasticache.cache.c8gn.large'|'elasticache.cache.c8gn.xlarge'|'elasticache.cache.c8gn.2xlarge'|'elasticache.cache.c8gn.4xlarge'|'elasticache.cache.c8gn.8xlarge'|'elasticache.cache.c8gn.12xlarge'|'elasticache.cache.c8gn.16xlarge'|Omitted  $size
     * @param  'allkeys-lru'|'noeviction'|'volatile-lru'|'allkeys-random'|'volatile-random'|'volatile-ttl'|'allkeys-lfu'|'volatile-lfu'|null|Omitted  $evictionPolicy
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
        public bool|Omitted $autoUpgradeEnabled = Omitted::Value,
        public bool|Omitted $isPublic = Omitted::Value,
        public string|null|Omitted $evictionPolicy = Omitted::Value,
        public bool|Omitted $usesHibernation = Omitted::Value,
        public int|string|null|Omitted $hibernationTimeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'size' => $this->size,
            'auto_upgrade_enabled' => $this->autoUpgradeEnabled,
            'is_public' => $this->isPublic,
            'eviction_policy' => $this->evictionPolicy,
            'uses_hibernation' => $this->usesHibernation,
            'hibernation_timeout' => $this->hibernationTimeout,
        ];
    }
}
