<?php

header('Content-Type: application/json');

$counterFile = sys_get_temp_dir() . '/estateconnect-retry-count2.txt';

$attempts = file_exists($counterFile)
    ? (int) file_get_contents($counterFile)
    : 0;

$attempts++;

file_put_contents($counterFile, (string) $attempts);

if ($attempts <= 2) {
    http_response_code(503);

    echo json_encode([
        'status' => 'unavailable',
        'attempt' => $attempts,
        'message' => 'Temporary service failure'
    ]);

    exit;
}

http_response_code(200);

echo json_encode([
    'status' => 'success',
    'attempt' => $attempts,
    'message' => 'Property valuation service is available'
]);