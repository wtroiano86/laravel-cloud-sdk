<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Domains;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateDomainRequest extends Fields
{
    /**
     * @param  'root_to_www'|'www_to_root'|null|Omitted  $wwwRedirect
     * @param  'dns_proxy'|'dns'|'none'|null|Omitted  $cloudflareStrategy
     * @param  'pre_verification'|'real_time'|null|Omitted  $verificationMethod
     */
    public function __construct(
        public string $name,
        public string|null|Omitted $wwwRedirect = Omitted::Value,
        public bool|null|Omitted $wildcardEnabled = Omitted::Value,
        public bool|null|Omitted $allowDowntime = Omitted::Value,
        public string|null|Omitted $cloudflareStrategy = Omitted::Value,
        public string|null|Omitted $verificationMethod = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'www_redirect' => $this->wwwRedirect,
            'wildcard_enabled' => $this->wildcardEnabled,
            'allow_downtime' => $this->allowDowntime,
            'cloudflare_strategy' => $this->cloudflareStrategy,
            'verification_method' => $this->verificationMethod,
        ];
    }
}
