<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Commands;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListCommandsQuery extends Fields
{
    /**
     * @param  'pending'|'command.created'|'command.running'|'command.failure'|'command.success'|Omitted  $filterStatus
     * @param  list<'environment'|'deployment'|'initiator'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterStatus = Omitted::Value,
        public string|Omitted $filterCommand = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[status]' => $this->filterStatus,
            'filter[command]' => $this->filterCommand,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
