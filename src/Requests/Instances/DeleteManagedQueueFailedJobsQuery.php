<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class DeleteManagedQueueFailedJobsQuery extends Fields
{
    public function __construct(
        public string|Omitted $jobIds = Omitted::Value,
        public string|Omitted $failedBefore = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'jobIds' => $this->jobIds,
            'failedBefore' => $this->failedBefore,
        ];
    }
}
