<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Domains;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class GetDomainQuery extends Fields
{
    /**
     * @param  list<'environment'>|Omitted  $include
     */
    public function __construct(
        public bool|Omitted $verify = Omitted::Value,
        public array|Omitted $include = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'verify' => $this->verify,
            'include' => $this->include,
        ];
    }
}
