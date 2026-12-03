<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;

final readonly class UpdateDatabaseRequest extends Fields
{
    public function __construct(
        public UpdateDatabaseRequestConfig0|UpdateDatabaseRequestConfig1|UpdateDatabaseRequestConfig2 $config,
    ) {}

    public function fields(): array
    {
        return [
            'config' => $this->config,
        ];
    }
}
