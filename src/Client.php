<?php

declare(strict_types=1);

namespace WTroiano\Cloud;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\ClientInterface;
use SensitiveParameter;
use WTroiano\Cloud\Internal\Transport;
use WTroiano\Cloud\Resources\ResourceAccessors;

final readonly class Client
{
    use ResourceAccessors;

    private Transport $transport;

    public function __construct(#[SensitiveParameter] string $token, ClientInterface $http = new HttpClient())
    {
        $this->transport = new Transport($token, $http);
    }
}
