<?php

use App\Services\JsonPlaceholderClient;

require dirname(__DIR__) . '/vendor/autoload.php';

$client = new JsonPlaceholderClient();
$result = $client->createPost([
     'title' => 'Modern Apartment',
    'body' => 'Two-bedroom property in Kampala',
    'userId' => 1
]);

echo json_encode($result, JSON_PRETTY_PRINT);

