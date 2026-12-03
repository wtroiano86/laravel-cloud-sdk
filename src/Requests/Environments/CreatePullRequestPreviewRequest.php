<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreatePullRequestPreviewRequest extends Fields
{
    public function __construct(
        public string|null|Omitted $automationId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'automation_id' => $this->automationId,
        ];
    }
}
