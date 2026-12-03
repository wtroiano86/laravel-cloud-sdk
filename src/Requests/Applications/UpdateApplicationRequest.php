<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Applications;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateApplicationRequest extends Fields
{
    /**
     * @param  'github'|'github_enterprise'|'gitlab'|'gitlab_self_hosted'|'bitbucket'|Omitted  $sourceControlProviderType
     */
    public function __construct(
        public string|Omitted $sourceControlProviderType = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $slug = Omitted::Value,
        public string|Omitted $defaultEnvironmentId = Omitted::Value,
        public string|Omitted $repository = Omitted::Value,
        public string|null|Omitted $slackChannel = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'source_control_provider_type' => $this->sourceControlProviderType,
            'name' => $this->name,
            'slug' => $this->slug,
            'default_environment_id' => $this->defaultEnvironmentId,
            'repository' => $this->repository,
            'slack_channel' => $this->slackChannel,
        ];
    }
}
