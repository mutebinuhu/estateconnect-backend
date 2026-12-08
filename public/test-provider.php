<?php
require dirname(__DIR__) . '/vendor/autoload.php';
use Dotenv\Dotenv;
use App\Classes\MockValuationClient;
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

try {
    $client = new MockValuationClient();

    $result = $client->getValuationProvider();
    http_response_code($result['status_code']);
    echo json_encode($result);

} catch (\Exception $e) {
     error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to contact valuation provider'
    ]);
}
