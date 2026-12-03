<?php

declare(strict_types=1);

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use WTroiano\Cloud\Client;
use WTroiano\Cloud\Requests\Applications\ListApplicationsQuery;

require __DIR__.'/vendor/autoload.php';

$handler = new MockHandler([new Response(200, [], '{"data":[{"id":"verified"}]}')]);
$client = new Client('fixture-token', new HttpClient(['handler' => $handler]));
$data = $client->applications()->listApplications(new ListApplicationsQuery(page: 3))->json();

if ($handler->getLastRequest()->getUri()->getQuery() !== 'page=3' || $data['data'][0]['id'] !== 'verified') {
    throw new RuntimeException('Installed client request or response differs from the contract.');
}
