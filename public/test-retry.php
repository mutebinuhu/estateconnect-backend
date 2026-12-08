<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\RetryTestClient;

 $client = new RetryTestClient();
 header('Content-Type: application/json');

echo json_encode($client->testRetry());
