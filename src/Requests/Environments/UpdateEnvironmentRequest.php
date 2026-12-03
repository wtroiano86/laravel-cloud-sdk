<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class UpdateEnvironmentRequest extends Fields
{
    /**
     * @param  'blue'|'green'|'orange'|'purple'|'red'|'yellow'|'cyan'|'gray'|Omitted  $color
     * @param  '8.2:1'|'8.3:1'|'8.4:1'|'8.5:1'|Omitted  $phpVersion
     * @param  '20'|'22'|'24'|'26'|Omitted  $nodeVersion
     * @param  list<string>|Omitted  $buildAddons
     * @param  list<UpdateEnvironmentRequestFilesystemKeysItem>|Omitted  $filesystemKeys
     * @param  'default'|'bypass'|Omitted  $cacheStrategy
     * @param  'deny'|'sameorigin'|'all'|Omitted  $responseHeadersFrame
     * @param  'nosniff'|'none'|Omitted  $responseHeadersContentType
     * @param  'index, follow'|'noindex, nofollow'|Omitted  $responseHeadersRobotsTag
     */
    public function __construct(
        public UpdateEnvironmentRequestServing|Omitted $serving = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $slug = Omitted::Value,
        public string|Omitted $color = Omitted::Value,
        public string|Omitted $branch = Omitted::Value,
        public bool|Omitted $usesPushToDeploy = Omitted::Value,
        public bool|Omitted $usesDeployHook = Omitted::Value,
        public int|Omitted $timeout = Omitted::Value,
        public string|Omitted $phpVersion = Omitted::Value,
        public string|null|Omitted $buildCommand = Omitted::Value,
        public string|Omitted $nodeVersion = Omitted::Value,
        public string|null|Omitted $deployCommand = Omitted::Value,
        public string|null|Omitted $postDeployCommand = Omitted::Value,
        public array|Omitted $buildAddons = Omitted::Value,
        public string|null|Omitted $startCommand = Omitted::Value,
        public bool|Omitted $usesVanityDomain = Omitted::Value,
        public string|null|Omitted $databaseSchemaId = Omitted::Value,
        public string|null|Omitted $cacheId = Omitted::Value,
        public string|null|Omitted $modelGatewayKeyId = Omitted::Value,
        public string|null|Omitted $websocketApplicationId = Omitted::Value,
        public array|Omitted $filesystemKeys = Omitted::Value,
        public bool|Omitted $usesOctane = Omitted::Value,
        public int|Omitted $sleepTimeout = Omitted::Value,
        public int|null|Omitted $hibernationWakeUpInterval = Omitted::Value,
        public int|Omitted $shutdownTimeout = Omitted::Value,
        public string|null|Omitted $awsRoleArn = Omitted::Value,
        public bool|Omitted $usesPurgeEdgeCacheOnDeploy = Omitted::Value,
        public bool|Omitted $usesReadOnlyBuildToken = Omitted::Value,
        public string|null|Omitted $nightwatchToken = Omitted::Value,
        public string|Omitted $cacheStrategy = Omitted::Value,
        public string|Omitted $responseHeadersFrame = Omitted::Value,
        public string|Omitted $responseHeadersContentType = Omitted::Value,
        public string|Omitted $responseHeadersRobotsTag = Omitted::Value,
        public UpdateEnvironmentRequestResponseHeadersHsts|Omitted $responseHeadersHsts = Omitted::Value,
        public bool|Omitted $firewallBlockPath = Omitted::Value,
        public bool|Omitted $firewallBrowserIntegrityCheck = Omitted::Value,
        public bool|Omitted $usesHttpBasicAuth = Omitted::Value,
        public string|null|Omitted $httpBasicAuthPassword = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'serving' => $this->serving,
            'name' => $this->name,
            'slug' => $this->slug,
            'color' => $this->color,
            'branch' => $this->branch,
            'uses_push_to_deploy' => $this->usesPushToDeploy,
            'uses_deploy_hook' => $this->usesDeployHook,
            'timeout' => $this->timeout,
            'php_version' => $this->phpVersion,
            'build_command' => $this->buildCommand,
            'node_version' => $this->nodeVersion,
            'deploy_command' => $this->deployCommand,
            'post_deploy_command' => $this->postDeployCommand,
            'build_addons' => $this->buildAddons,
            'start_command' => $this->startCommand,
            'uses_vanity_domain' => $this->usesVanityDomain,
            'database_schema_id' => $this->databaseSchemaId,
            'cache_id' => $this->cacheId,
            'model_gateway_key_id' => $this->modelGatewayKeyId,
            'websocket_application_id' => $this->websocketApplicationId,
            'filesystem_keys' => $this->filesystemKeys,
            'uses_octane' => $this->usesOctane,
            'sleep_timeout' => $this->sleepTimeout,
            'hibernation_wake_up_interval' => $this->hibernationWakeUpInterval,
            'shutdown_timeout' => $this->shutdownTimeout,
            'aws_role_arn' => $this->awsRoleArn,
            'uses_purge_edge_cache_on_deploy' => $this->usesPurgeEdgeCacheOnDeploy,
            'uses_read_only_build_token' => $this->usesReadOnlyBuildToken,
            'nightwatch_token' => $this->nightwatchToken,
            'cache_strategy' => $this->cacheStrategy,
            'response_headers_frame' => $this->responseHeadersFrame,
            'response_headers_content_type' => $this->responseHeadersContentType,
            'response_headers_robots_tag' => $this->responseHeadersRobotsTag,
            'response_headers_hsts' => $this->responseHeadersHsts,
            'firewall_block_path' => $this->firewallBlockPath,
            'firewall_browser_integrity_check' => $this->firewallBrowserIntegrityCheck,
            'uses_http_basic_auth' => $this->usesHttpBasicAuth,
            'http_basic_auth_password' => $this->httpBasicAuthPassword,
        ];
    }
}
