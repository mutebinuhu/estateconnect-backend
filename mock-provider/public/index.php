<?php
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__,2));
$dotenv->load();

header('Content-Type: application/json');

$expectedToken = $_ENV["MOCK_PROVIDER_TOKEN"] ?? "";
$authorizationHeader = $_SERVER["HTTP_AUTHORIZATION"] ?? "";
if(!$expectedToken)
{
    http_response_code(500);
    echo json_encode([
        'error' => 'Provider authentication is not configured'
    ]);

    exit;
}
if(!str_starts_with($authorizationHeader, "Bearer"))
    {
         http_response_code(401);

        echo json_encode([
            'error' => 'Missing or invalid authentication token'
        ]);

        exit;
    }
$providedToken = substr($authorizationHeader, 7);
if(!hash_equals($providedToken, $expectedToken))
    {
          http_response_code(401);

            echo json_encode([
                'error' => 'Invalid authentication token'
            ]);

            exit;
    }
    echo json_encode([
        'message' => 'Authentication successful',
        'provider' => 'EstateConnect Mock Valuation Provider'
    ]);