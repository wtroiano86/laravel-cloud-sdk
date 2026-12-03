<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateDatabaseRequestConfig1 extends Fields
{
    /**
     * @param  'mysql-flex-512mb'|'mysql-flex-1gb'|'mysql-flex-2gb'|'mysql-pro-4gb'|'mysql-pro-8gb'|'mysql-pro-16gb'|'mysql-pro-32gb'  $size
     */
    public function __construct(
        public string $size,
        public int $storage,
        public bool $isPublic,
        public bool $usesScheduledSnapshots,
        public int $retentionDays,
        public string|null|Omitted $maintenanceWindow = Omitted::Value,
        public int|Omitted $suspendSeconds = Omitted::Value,
        public int|null|Omitted $storageAutoscaleMaxGb = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'size' => $this->size,
            'storage' => $this->storage,
            'is_public' => $this->isPublic,
            'uses_scheduled_snapshots' => $this->usesScheduledSnapshots,
            'retention_days' => $this->retentionDays,
            'maintenance_window' => $this->maintenanceWindow,
            'suspend_seconds' => $this->suspendSeconds,
            'storage_autoscale_max_gb' => $this->storageAutoscaleMaxGb,
        ];
    }
}
