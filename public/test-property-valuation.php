<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\PropertyResponseValidator;
use App\Services\PropertyValuationClient;
$validator = new PropertyResponseValidator();
$client = new PropertyValuationClient($validator);

try {
    $properties = $client->getProperties();

    header('Content-Type: application/json');

    echo json_encode($properties, JSON_PRETTY_PRINT);
} catch (\Throwable $th) {
     http_response_code(502);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => $th->getMessage()
    ], JSON_PRETTY_PRINT);
}