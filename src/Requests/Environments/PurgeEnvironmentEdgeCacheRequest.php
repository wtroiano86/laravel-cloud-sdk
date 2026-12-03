<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class PurgeEnvironmentEdgeCacheRequest extends Fields
{
    /**
     * @param  string|list<string>|Omitted  $tag
     */
    public function __construct(
        public string|null|Omitted $path = Omitted::Value,
        public string|null|Omitted $prefix = Omitted::Value,
        public string|array|Omitted $tag = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'prefix' => $this->prefix,
            'tag' => $this->tag,
        ];
    }
}
