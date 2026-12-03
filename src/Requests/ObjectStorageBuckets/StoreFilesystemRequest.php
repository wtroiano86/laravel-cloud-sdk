<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ObjectStorageBuckets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreFilesystemRequest extends Fields
{
    /**
     * @param  'private'|'public'  $visibility
     * @param  'default'|'eu'|'us'  $jurisdiction
     * @param  'read_write'|'read_only'  $keyPermission
     * @param  'automatic'|null|Omitted  $locationHint
     * @param  list<string>|null|Omitted  $allowedOrigins
     */
    public function __construct(
        public string $name,
        public string $visibility,
        public string $jurisdiction,
        public string $keyName,
        public string $keyPermission,
        public string|null|Omitted $locationHint = Omitted::Value,
        public array|null|Omitted $allowedOrigins = Omitted::Value,
        public StoreFilesystemRequestCorsSettings|null|Omitted $corsSettings = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'visibility' => $this->visibility,
            'jurisdiction' => $this->jurisdiction,
            'key_name' => $this->keyName,
            'key_permission' => $this->keyPermission,
            'location_hint' => $this->locationHint,
            'allowed_origins' => $this->allowedOrigins,
            'cors_settings' => $this->corsSettings,
        ];
    }
}
