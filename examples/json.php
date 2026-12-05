<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use PriceBell\Client;

$client = new Client(); // reads PRICEBELL_API_KEY
$response = $client->searchGoogleShopping(['query' => 'airpods pro 2']);
echo json_encode($response->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
