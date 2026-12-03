<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Secrets;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateSecretRequest extends Fields
{
    public function __construct(
        public string $key,
        public string|Omitted $keyPairId = Omitted::Value,
        public string|null|Omitted $value = Omitted::Value,
        public string|null|Omitted $notes = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'key' => $this->key,
            'key_pair_id' => $this->keyPairId,
            'value' => $this->value,
            'notes' => $this->notes,
        ];
    }
}
