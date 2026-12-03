<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Resources;

/**
 * @method static Resources\Applications applications()
 * @method static Resources\BackgroundProcesses backgroundProcesses()
 * @method static Resources\BucketKeys bucketKeys()
 * @method static Resources\Caches caches()
 * @method static Resources\Commands commands()
 * @method static Resources\DatabaseClusters databaseClusters()
 * @method static Resources\DatabaseRestores databaseRestores()
 * @method static Resources\DatabaseSnapshots databaseSnapshots()
 * @method static Resources\DatabaseUsers databaseUsers()
 * @method static Resources\Databases databases()
 * @method static Resources\DatabasesLegacy databasesLegacy()
 * @method static Resources\DedicatedClusters dedicatedClusters()
 * @method static Resources\Deployments deployments()
 * @method static Resources\Domains domains()
 * @method static Resources\EdgeNetworks edgeNetworks()
 * @method static Resources\Email email()
 * @method static Resources\Environments environments()
 * @method static Resources\Instances instances()
 * @method static Resources\Meta meta()
 * @method static Resources\ModelGateway modelGateway()
 * @method static Resources\ObjectStorageBuckets objectStorageBuckets()
 * @method static Resources\OrganizationDomains organizationDomains()
 * @method static Resources\ScheduledCommands scheduledCommands()
 * @method static Resources\Secrets secrets()
 * @method static Resources\Usage usage()
 * @method static Resources\WebSocketApplications webSocketApplications()
 * @method static Resources\WebSocketClusters webSocketClusters()
 * @method static Resources\Webhooks webhooks()
 */
final class Cloud extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
