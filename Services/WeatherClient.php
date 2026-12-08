<?php
namespace App\Services;

use GuzzleHttp\Client;

class WeatherClient
{
    private Client $client;
    public function __construct()
    {
       $this->client = new Client([
        "base_uri"=>"https://api.open-meteo.com/",
        "timeout"=>10
       ]);
    }
    public function getCurrentWeather():array
    {
        $response = $this->client->get("v1/forecast", [
            "headers"=>[
                "Accept"=>"application/json",
            ],
            "query"=>[
                "latitude"=>0.3476,
                 'longitude' => 32.5825,
                'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m'
            ]
        ]);
        $status = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        return json_decode($body, true);
    }
}