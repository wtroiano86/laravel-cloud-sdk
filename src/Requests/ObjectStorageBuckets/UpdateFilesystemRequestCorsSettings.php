<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ObjectStorageBuckets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateFilesystemRequestCorsSettings extends Fields
{
    /**
     * @param  list<string>|null|Omitted  $allowedOrigins
     * @param  list<'GET'|'POST'|'PUT'|'DELETE'|'HEAD'>|null|Omitted  $allowedMethods
     * @param  list<string>|null|Omitted  $allowedHeaders
     * @param  list<string>|null|Omitted  $exposeHeaders
     */
    public function __construct(
        public array|null|Omitted $allowedOrigins = Omitted::Value,
        public array|null|Omitted $allowedMethods = Omitted::Value,
        public array|null|Omitted $allowedHeaders = Omitted::Value,
        public array|null|Omitted $exposeHeaders = Omitted::Value,
        public int|null|Omitted $maxAgeSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'allowed_origins' => $this->allowedOrigins,
            'allowed_methods' => $this->allowedMethods,
            'allowed_headers' => $this->allowedHeaders,
            'expose_headers' => $this->exposeHeaders,
            'max_age_seconds' => $this->maxAgeSeconds,
        ];
    }
}
