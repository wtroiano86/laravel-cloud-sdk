<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\ModelGateway;

use WTroiano\Cloud\Fields;

final readonly class TopUpModelGatewayCreditsRequest extends Fields
{
    public function __construct(
        public int $amountCents,
        public bool $autoTopUp,
        public int $thresholdCents,
    ) {}

    public function fields(): array
    {
        return [
            'amount_cents' => $this->amountCents,
            'auto_top_up' => $this->autoTopUp,
            'threshold_cents' => $this->thresholdCents,
        ];
    }
}
