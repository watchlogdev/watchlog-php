<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Watchlog\Client;

$client = new Client(); // reads WATCHLOG_API_KEY
$response = $client->searchWatches(['query' => 'submariner']);
echo json_encode($response->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
