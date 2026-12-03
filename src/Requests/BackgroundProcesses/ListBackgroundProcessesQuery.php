<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\BackgroundProcesses;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListBackgroundProcessesQuery extends Fields
{
    /**
     * @param  list<'instance'>|Omitted  $include
     */
    public function __construct(
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
