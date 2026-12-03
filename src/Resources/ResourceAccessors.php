<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Resources;

trait ResourceAccessors
{
    public function applications(): Applications
    {
        return new Applications($this->transport);
    }

    public function backgroundProcesses(): BackgroundProcesses
    {
        return new BackgroundProcesses($this->transport);
    }

    public function bucketKeys(): BucketKeys
    {
        return new BucketKeys($this->transport);
    }

    public function caches(): Caches
    {
        return new Caches($this->transport);
    }

    public function commands(): Commands
    {
        return new Commands($this->transport);
    }

    public function databaseClusters(): DatabaseClusters
    {
        return new DatabaseClusters($this->transport);
    }

    public function databaseRestores(): DatabaseRestores
    {
        return new DatabaseRestores($this->transport);
    }

    public function databaseSnapshots(): DatabaseSnapshots
    {
        return new DatabaseSnapshots($this->transport);
    }

    public function databaseUsers(): DatabaseUsers
    {
        return new DatabaseUsers($this->transport);
    }

    public function databases(): Databases
    {
        return new Databases($this->transport);
    }

    public function databasesLegacy(): DatabasesLegacy
    {
        return new DatabasesLegacy($this->transport);
    }

    public function dedicatedClusters(): DedicatedClusters
    {
        return new DedicatedClusters($this->transport);
    }

    public function deployments(): Deployments
    {
        return new Deployments($this->transport);
    }

    public function domains(): Domains
    {
        return new Domains($this->transport);
    }

    public function edgeNetworks(): EdgeNetworks
    {
        return new EdgeNetworks($this->transport);
    }

    public function email(): Email
    {
        return new Email($this->transport);
    }

    public function environments(): Environments
    {
        return new Environments($this->transport);
    }

    public function instances(): Instances
    {
        return new Instances($this->transport);
    }

    public function meta(): Meta
    {
        return new Meta($this->transport);
    }

    public function modelGateway(): ModelGateway
    {
        return new ModelGateway($this->transport);
    }

    public function objectStorageBuckets(): ObjectStorageBuckets
    {
        return new ObjectStorageBuckets($this->transport);
    }

    public function organizationDomains(): OrganizationDomains
    {
        return new OrganizationDomains($this->transport);
    }

    public function scheduledCommands(): ScheduledCommands
    {
        return new ScheduledCommands($this->transport);
    }

    public function secrets(): Secrets
    {
        return new Secrets($this->transport);
    }

    public function usage(): Usage
    {
        return new Usage($this->transport);
    }

    public function webSocketApplications(): WebSocketApplications
    {
        return new WebSocketApplications($this->transport);
    }

    public function webSocketClusters(): WebSocketClusters
    {
        return new WebSocketClusters($this->transport);
    }

    public function webhooks(): Webhooks
    {
        return new Webhooks($this->transport);
    }
}
