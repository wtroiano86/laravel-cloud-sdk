<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Applications;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateApplicationRequest extends Fields
{
    /**
     * @param  'us-east-1'|'us-east-2'|'ca-central-1'|'eu-central-1'|'eu-west-1'|'eu-west-2'|'eu-west-3'|'me-central-1'|'ap-southeast-1'|'ap-southeast-2'|'ap-northeast-1'  $region
     * @param  'laravel'|'laravel-react'|'laravel-vue'|'laravel-livewire'|'laravel-svelte'|'laravel-rust'|'laravel-go'|'nextjs'|'nuxt'|'express'|'go'|'django'|'fastapi'|'rails'|'astro'|'agent-kit'|null|Omitted  $starterKit
     * @param  'github'|'github_enterprise'|'gitlab'|'gitlab_self_hosted'|'bitbucket'|Omitted  $sourceControlProviderType
     */
    public function __construct(
        public string $repository,
        public string $name,
        public string $region,
        public CreateApplicationRequestServing|Omitted $serving = Omitted::Value,
        public string|null|Omitted $starterKit = Omitted::Value,
        public string|null|Omitted $buildCommand = Omitted::Value,
        public string|Omitted $sourceControlProviderType = Omitted::Value,
        public string|null|Omitted $rootDirectory = Omitted::Value,
        public string|null|Omitted $clusterId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'repository' => $this->repository,
            'name' => $this->name,
            'region' => $this->region,
            'serving' => $this->serving,
            'starter_kit' => $this->starterKit,
            'build_command' => $this->buildCommand,
            'source_control_provider_type' => $this->sourceControlProviderType,
            'root_directory' => $this->rootDirectory,
            'cluster_id' => $this->clusterId,
        ];
    }
}
