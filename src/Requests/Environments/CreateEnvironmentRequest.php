<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateEnvironmentRequest extends Fields
{
    public function __construct(
        public string $branch,
        public string $name,
        public CreateEnvironmentRequestServing|Omitted $serving = Omitted::Value,
        public string|null|Omitted $buildCommand = Omitted::Value,
        public string|null|Omitted $clusterId = Omitted::Value,
        public string|null|Omitted $edgeNetworkId = Omitted::Value,
        public bool|Omitted $usesHttpBasicAuth = Omitted::Value,
        public string|null|Omitted $httpBasicAuthPassword = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'branch' => $this->branch,
            'name' => $this->name,
            'serving' => $this->serving,
            'build_command' => $this->buildCommand,
            'cluster_id' => $this->clusterId,
            'edge_network_id' => $this->edgeNetworkId,
            'uses_http_basic_auth' => $this->usesHttpBasicAuth,
            'http_basic_auth_password' => $this->httpBasicAuthPassword,
        ];
    }
}
