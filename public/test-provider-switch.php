<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Adapters\ProviderAAdapter;
use App\Services\Mappers\PropertyMapper;

use App\Services\PropertyIntegrationService;
use App\Services\PropertyResponseValidator;
use App\Services\PropertyValuationClient;

$validator = new PropertyResponseValidator();
$client = new PropertyValuationClient($validator);
$adapter = new ProviderAAdapter(new PropertyMapper(), $client);

$integration = new PropertyIntegrationService($adapter);

$properties = $integration->importProperties();
foreach($properties as $property)
    {
        echo "{$property->title}" . "<br>";
        echo "{$property->price}" . "<br>";

    }


