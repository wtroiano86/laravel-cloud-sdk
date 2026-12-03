<?php

declare(strict_types=1);

namespace WTroiano\Cloud;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;

final class ApiException extends RuntimeException
{
    public function __construct(public readonly ResponseInterface $response)
    {
        $status = $response->getStatusCode();
        parent::__construct(sprintf('Laravel Cloud returned HTTP %d.', $status), $status);
    }
}
