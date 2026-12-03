<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListEnvironmentsQuery extends Fields
{
    /**
     * @param  list<'application'|'branch'|'deployments'|'currentDeployment'|'primaryDomain'|'instances'|'database'|'cache'|'buckets'|'bucketKeys'|'automation'|'websocketApplication'|'modelGatewayKey'|'secrets'>|Omitted  $include
     */
    public function __construct(
        public string|Omitted $filterName = Omitted::Value,
        public string|Omitted $filterStatus = Omitted::Value,
        public string|Omitted $filterSlug = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'filter[name]' => $this->filterName,
            'filter[status]' => $this->filterStatus,
            'filter[slug]' => $this->filterSlug,
            'include' => $this->include,
            'page' => $this->page,
        ];
    }
}
