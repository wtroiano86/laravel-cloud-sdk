<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ModelGateway;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListModelGatewayRequestsQuery extends Fields
{
    /**
     * @param  '1h'|'24h'|'7d'|'30d'|Omitted  $period
     * @param  'created_at'|'-created_at'|'model'|'-model'|Omitted  $sort
     */
    public function __construct(
        public string|Omitted $period = Omitted::Value,
        public string|Omitted $sort = Omitted::Value,
        public int|Omitted $page = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'period' => $this->period,
            'sort' => $this->sort,
            'page' => $this->page,
        ];
    }
}
