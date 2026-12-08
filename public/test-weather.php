<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\WeatherClient;

$client = new WeatherClient();
$weather = $client->getCurrentWeather();
header('Content-Type: application/json');
echo json_encode($weather, JSON_PRETTY_PRINT);