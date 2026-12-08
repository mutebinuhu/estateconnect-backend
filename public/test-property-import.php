
<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use App\Classes\Database;
use App\Services\PropertyResponseValidator;
use App\Services\PropertyValuationClient;
use App\Adapters\ProviderAAdapter;
use App\Services\PropertyIntegrationService;
use App\Repositories\ImportedPropertyRepository;
use App\Services\Mappers\PropertyMapper as MappersPropertyMapper;
use App\Services\PropertyImportService;

header('Content-Type: application/json');

try {
    // Load environment variables
    Dotenv::createImmutable(dirname(__DIR__))->load();

    // Set up Provider A
    $validator = new PropertyResponseValidator();
    $client = new PropertyValuationClient($validator);
    $mapper = new MappersPropertyMapper();

    $adapter = new ProviderAAdapter($client, $mapper);

    // Set up integration service
    $integration = new PropertyIntegrationService($adapter);

    // Set up database repository
    $database = new Database();
    $repository = new ImportedPropertyRepository($database);

    // Run import
    $importService = new PropertyImportService(
        $integration,
        $repository
    );

    $results = $importService->import('Provider A');

    echo json_encode([
        'success' => true,
        'results' => $results
    ], JSON_PRETTY_PRINT);

} catch (\Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
