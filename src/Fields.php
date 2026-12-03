<?php

declare(strict_types=1);

namespace WTroiano\Cloud;

use JsonSerializable;
use stdClass;

abstract readonly class Fields implements JsonSerializable
{
    /** @return array<string, mixed> */
    abstract public function fields(): array;

    final public function jsonSerialize(): stdClass
    {
        return (object) array_filter($this->fields(), static fn (mixed $value): bool => $value !== Omitted::Value);
    }
}
