<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\PropertyResponseValidator;

$validator = new PropertyResponseValidator();

$data = [
    'property_id' => 101,
    'title' => 'The Best Title',
    'price' =>250000,
    'currency' => 'AED'
];

$result = $validator->validate($data);

header('Content-Type: application/json');

echo json_encode($result, JSON_PRETTY_PRINT);