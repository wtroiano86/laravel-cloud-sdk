<?php

declare(strict_types=1);

namespace Tests\Types;

use WTroiano\Cloud\Client;

/** Consumer fixture for the two documented queue response media types. */
function pausedQueueIdentifier(Client $client, string $instance): string
{
    $body = $client->instances()->pauseAManagedQueue($instance)->json();

    return is_string($body) ? $body : $body['data']['id'];
}
