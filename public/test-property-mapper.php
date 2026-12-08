<?php
require dirname(__DIR__) . '/vendor/autoload.php';
use App\DTO\PropertyDTO;
use App\Services\PropertyValuationClient;
use App\Services\PropertyResponseValidator;
use App\Services\Mappers\PropertyMapper;

$validator = new PropertyResponseValidator();
$client = new PropertyValuationClient($validator);
$mapper = new PropertyMapper();

try {
    $properties = $client->getProperties();
    $propertyDTO = [];
    foreach ($properties as $property)
        {
            $propertyDTO[] = $mapper->toDto($property);
        }
    header('Content-Type: application/json');
    echo json_encode($propertyDTO, JSON_PRETTY_PRINT);

} catch (\Throwable $th) {
        http_response_code(502);
        header('Content-Type: application/json');
        echo json_encode([
            "error"=>$th->getMessage()
        
        ], JSON_PRETTY_PRINT);
}