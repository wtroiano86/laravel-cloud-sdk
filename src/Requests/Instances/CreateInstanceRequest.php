<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Instances;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class CreateInstanceRequest extends Fields
{
    /**
     * @param  'service'|'managed_queue'  $type
     * @param  'flex-512mb'|'flex-1gb'|'flex-2gb'|'flex.c-1vcpu-256mb'|'flex.g-1vcpu-512mb'|'flex.m-1vcpu-1gb'|'flex.c-2vcpu-512mb'|'flex.g-2vcpu-1gb'|'flex.m-2vcpu-2gb'|'flex.c-4vcpu-1gb'|'flex.g-4vcpu-2gb'|'flex.m-4vcpu-4gb'|'flex.c-8vcpu-2gb'|'flex.g-8vcpu-4gb'|'flex.m-8vcpu-8gb'|'pro.c-1vcpu-1gb'|'pro.g-1vcpu-2gb'|'pro.m-1vcpu-4gb'|'pro.c-2vcpu-2gb'|'pro.g-2vcpu-4gb'|'pro.m-2vcpu-8gb'|'pro.c-4vcpu-4gb'|'pro.g-4vcpu-8gb'|'pro.m-4vcpu-16gb'|'pro.c-8vcpu-8gb'|'pro.g-8vcpu-16gb'|'pro.m-8vcpu-32gb'|'dedicated.c-0.25vcpu-512mb'|'dedicated.c-0.5vcpu-1gb'|'dedicated.c-1vcpu-2gb'|'dedicated.g-1vcpu-4gb'|'dedicated.m-1vcpu-8gb'|'dedicated.c-2vcpu-4gb'|'dedicated.g-2vcpu-8gb'|'dedicated.m-2vcpu-16gb'|'dedicated.c-4vcpu-8gb'|'dedicated.g-4vcpu-16gb'|'dedicated.m-4vcpu-32gb'|'dedicated.c-8vcpu-16gb'|'dedicated.g-8vcpu-32gb'|'dedicated.m-8vcpu-64gb'|'mq-pro-256mb'|'mq-pro-512mb'|'mq-pro-1gb'|'mq-pro-2gb'|'mq-pro-4gb'|'mq-pro-8gb'|'mq-dedicated-256mb'|'mq-dedicated-512mb'|'mq-dedicated-1gb'|'mq-dedicated-2gb'|'mq-dedicated-4gb'|'mq-dedicated-8gb'|'mq-dedicated-16gb'|'mq.flex.256mb'|'mq.flex.512mb'|'mq.flex.1gb'|'mq.flex.2gb'|'mq.pro.256mb'|'mq.pro.512mb'|'mq.pro.1gb'|'mq.pro.2gb'|'mq.pro.4gb'|'mq.pro.8gb'|'mq.dedicated.flex.256mb'|'mq.dedicated.flex.512mb'|'mq.dedicated.flex.1gb'|'mq.dedicated.flex.2gb'|'mq.dedicated.pro.256mb'|'mq.dedicated.pro.512mb'|'mq.dedicated.pro.1gb'|'mq.dedicated.pro.2gb'|'mq.dedicated.pro.4gb'|'mq.dedicated.pro.8gb'|'mq.dedicated.pro.16gb'  $size
     * @param  'none'|'custom'|'auto'  $scalingType
     * @param  list<CreateInstanceRequestBackgroundProcessesItem>|Omitted  $backgroundProcesses
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $size,
        public string $scalingType,
        public bool|Omitted $fifo = Omitted::Value,
        public int|Omitted $maxReplicas = Omitted::Value,
        public int|Omitted $minReplicas = Omitted::Value,
        public bool|Omitted $usesScheduler = Omitted::Value,
        public bool|Omitted $sleepWithApp = Omitted::Value,
        public int|null|Omitted $scalingCpuThresholdPercentage = Omitted::Value,
        public int|null|Omitted $scalingMemoryThresholdPercentage = Omitted::Value,
        public int|null|Omitted $visibilityTimeout = Omitted::Value,
        public int|null|Omitted $shutdownTimeout = Omitted::Value,
        public array|Omitted $backgroundProcesses = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'size' => $this->size,
            'scaling_type' => $this->scalingType,
            'fifo' => $this->fifo,
            'max_replicas' => $this->maxReplicas,
            'min_replicas' => $this->minReplicas,
            'uses_scheduler' => $this->usesScheduler,
            'sleep_with_app' => $this->sleepWithApp,
            'scaling_cpu_threshold_percentage' => $this->scalingCpuThresholdPercentage,
            'scaling_memory_threshold_percentage' => $this->scalingMemoryThresholdPercentage,
            'visibility_timeout' => $this->visibilityTimeout,
            'shutdown_timeout' => $this->shutdownTimeout,
            'background_processes' => $this->backgroundProcesses,
        ];
    }
}
