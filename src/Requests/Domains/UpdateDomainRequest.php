<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Domains;

use WTroiano\Cloud\Fields;

final readonly class UpdateDomainRequest extends Fields
{
    /**
     * @param  'pre_verification'|'real_time'  $verificationMethod
     */
    public function __construct(
        public string $verificationMethod,
    ) {}

    public function fields(): array
    {
        return [
            'verification_method' => $this->verificationMethod,
        ];
    }
}
