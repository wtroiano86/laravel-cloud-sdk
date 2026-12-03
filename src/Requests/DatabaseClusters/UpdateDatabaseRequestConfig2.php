<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateDatabaseRequestConfig2 extends Fields
{
    /**
     * @param  'db.m8g.large'|'db.m8g.xlarge'|'db.m8g.2xlarge'|'db.m8g.4xlarge'|'db.m8g.8xlarge'|'db.m8g.12xlarge'|'db.m8g.16xlarge'|'db.m7g.large'|'db.m7g.xlarge'|'db.m7g.2xlarge'|'db.m7g.4xlarge'|'db.m7g.8xlarge'|'db.m7g.12xlarge'|'db.m7g.16xlarge'|'db.t4g.micro'|'db.t4g.small'|'db.t4g.medium'|'db.t4g.large'|'db.t4g.xlarge'|'db.t4g.2xlarge'|'db.r8g.large'|'db.r8g.xlarge'|'db.r8g.2xlarge'|'db.r8g.4xlarge'|'db.r8g.8xlarge'|'db.r8g.12xlarge'|'db.r8g.16xlarge'  $size
     * @param  'single-az'|'single-az-with-read-replicas'|'multi-az'  $deploymentOption
     */
    public function __construct(
        public string $size,
        public int $storage,
        public bool $isPublic,
        public bool $usesPitr,
        public int $retentionDays,
        public string $deploymentOption,
        public string|null|Omitted $maintenanceWindow = Omitted::Value,
        public int|null|Omitted $readReplicas = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'size' => $this->size,
            'storage' => $this->storage,
            'is_public' => $this->isPublic,
            'uses_pitr' => $this->usesPitr,
            'retention_days' => $this->retentionDays,
            'deployment_option' => $this->deploymentOption,
            'maintenance_window' => $this->maintenanceWindow,
            'read_replicas' => $this->readReplicas,
        ];
    }
}
