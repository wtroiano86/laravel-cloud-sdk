<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ObjectStorageBuckets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateFilesystemRequest extends Fields
{
    /**
     * @param  'private'|'public'|Omitted  $visibility
     * @param  list<string>|null|Omitted  $allowedOrigins
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $visibility = Omitted::Value,
        public array|null|Omitted $allowedOrigins = Omitted::Value,
        public UpdateFilesystemRequestCorsSettings|null|Omitted $corsSettings = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'visibility' => $this->visibility,
            'allowed_origins' => $this->allowedOrigins,
            'cors_settings' => $this->corsSettings,
        ];
    }
}
