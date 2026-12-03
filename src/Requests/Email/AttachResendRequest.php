<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Email;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class AttachResendRequest extends Fields
{
    /**
     * @param  'create'|'reuse'|null|Omitted  $keyStrategy
     */
    public function __construct(
        public string $fromAddress,
        public string $fromName,
        public string|null|Omitted $keyStrategy = Omitted::Value,
        public string|null|Omitted $keyName = Omitted::Value,
        public string|null|Omitted $reuseKeyId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'from_address' => $this->fromAddress,
            'from_name' => $this->fromName,
            'key_strategy' => $this->keyStrategy,
            'key_name' => $this->keyName,
            'reuse_key_id' => $this->reuseKeyId,
        ];
    }
}
