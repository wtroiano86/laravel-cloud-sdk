<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEnvironmentRequestServing extends Fields
{
    /**
     * @param  'process'|Omitted  $mode
     */
    public function __construct(
        public string|Omitted $mode = Omitted::Value,
        public string|null|Omitted $root = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'mode' => $this->mode,
            'root' => $this->root,
        ];
    }
}
