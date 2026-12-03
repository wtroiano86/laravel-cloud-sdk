<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateEnvironmentRequestServing extends Fields
{
    /**
     * @param  'process'|'static'  $mode
     */
    public function __construct(
        public string $mode,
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
