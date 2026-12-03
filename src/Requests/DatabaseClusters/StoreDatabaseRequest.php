<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\DatabaseClusters;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class StoreDatabaseRequest extends Fields
{
    /**
     * @param  'laravel_mysql'|'aws_rds_mysql'|'aws_rds_postgres'|'neon_serverless_postgres'  $type
     * @param  ''  $version
     * @param  'us-east-1'|'us-east-2'|'ca-central-1'|'eu-central-1'|'eu-west-1'|'eu-west-2'|'eu-west-3'|'me-central-1'|'ap-southeast-1'|'ap-southeast-2'|'ap-northeast-1'  $region
     */
    public function __construct(
        public string $type,
        public string $version,
        public string $name,
        public string $region,
        public StoreDatabaseRequestConfig0|StoreDatabaseRequestConfig1|StoreDatabaseRequestConfig2 $config,
        public bool|Omitted $createDefaultDatabase = Omitted::Value,
        public string|null|Omitted $clusterId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'version' => $this->version,
            'name' => $this->name,
            'region' => $this->region,
            'config' => $this->config,
            'create_default_database' => $this->createDefaultDatabase,
            'cluster_id' => $this->clusterId,
        ];
    }
}
