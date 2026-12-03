<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseRestores;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreDatabaseRestoreRequest extends Fields
{
    public function __construct(
        public string $name,
        public string|null|Omitted $restoreTime = Omitted::Value,
        public string|null|Omitted $databaseSnapshotId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'restore_time' => $this->restoreTime,
            'database_snapshot_id' => $this->databaseSnapshotId,
        ];
    }
}
