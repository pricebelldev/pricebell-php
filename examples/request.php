<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use PriceBell\Client;

$client = new Client(); // reads PRICEBELL_API_KEY
try {
    $response = $client->request('GET', '/account');
    if ($response instanceof PriceBell\JsonResponse) {
        print_r($response->data);
    }
} catch (PriceBell\Exception\ApiException $exception) {
    fwrite(STDERR, sprintf("HTTP %d: %s\n", $exception->status, $exception->getMessage()));
}
