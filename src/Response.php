<?php

declare(strict_types=1);

namespace WTroiano\Cloud;

use Psr\Http\Message\ResponseInterface;

/** @template-covariant T */
final readonly class Response
{
    public function __construct(public ResponseInterface $http) {}

    /** @return T */
    public function json(): mixed
    {
        $bytes = (string) $this->http->getBody();

        /** @var T $decoded */
        $decoded = $bytes === '' ? null : json_decode($bytes, true, flags: JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);

        return $decoded;
    }
}
