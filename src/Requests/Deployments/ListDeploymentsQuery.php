<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Deployments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListDeploymentsQuery extends Fields
{
    /**
     * @param  list<'environment'|'initiator'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterStatus = Omitted::Value,
        public string|Omitted $filterBranchName = Omitted::Value,
        public string|Omitted $filterCommitHash = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[status]' => $this->filterStatus,
            'filter[branch_name]' => $this->filterBranchName,
            'filter[commit_hash]' => $this->filterCommitHash,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
