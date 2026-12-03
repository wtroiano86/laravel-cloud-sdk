<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class EnableEnvironmentInternalNetworkingRequest extends Fields
{
    /**
     * @param  'all'|'specific'  $accessLevel
     * @param  list<string>|Omitted  $environmentIds
     */
    public function __construct(
        public string $accessLevel,
        public array|Omitted $environmentIds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'access_level' => $this->accessLevel,
            'environment_ids' => $this->environmentIds,
        ];
    }
}
