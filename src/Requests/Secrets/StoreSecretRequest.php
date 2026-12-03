<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Secrets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreSecretRequest extends Fields
{
    public function __construct(
        public string $keyPairId,
        public string $key,
        public string $value,
        public string|null|Omitted $notes = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'key_pair_id' => $this->keyPairId,
            'key' => $this->key,
            'value' => $this->value,
            'notes' => $this->notes,
        ];
    }
}
