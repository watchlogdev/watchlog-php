<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Watchlog\Client;

$client = new Client(); // reads WATCHLOG_API_KEY
try {
    $response = $client->request('GET', '/account');
    if ($response instanceof Watchlog\JsonResponse) {
        print_r($response->data);
    }
} catch (Watchlog\Exception\ApiException $exception) {
    fwrite(STDERR, sprintf("HTTP %d: %s\n", $exception->status, $exception->getMessage()));
}
