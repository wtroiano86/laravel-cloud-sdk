<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Meta;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class SubmitAgentFeedbackRequest extends Fields
{
    /**
     * @param  'feedback'|'question'  $type
     */
    public function __construct(
        public string $type,
        public string $message,
        public string|null|Omitted $tool = Omitted::Value,
        public string|null|Omitted $environmentId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'message' => $this->message,
            'tool' => $this->tool,
            'environment_id' => $this->environmentId,
        ];
    }
}
