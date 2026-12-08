<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\JsonPlaceholderClient;

$client = new JsonPlaceholderClient();

$result = $client->getPost(99999999);

header('Content-Type: application/json');

echo json_encode($result, JSON_PRETTY_PRINT);