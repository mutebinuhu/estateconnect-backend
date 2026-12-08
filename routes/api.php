<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$method = $_SERVER["REQUEST_METHOD"];
$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

if ($method === "GET" && $uri === "/test") {
    $token = $_ENV["MOCK_PROVIDER_TOKEN"];
    $curl = curl_init("http://localhost:8890");
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER =>  true,
        CURLOPT_HTTPHEADER=>[
            "Authorization:Bearer $token"
        ]
    ]);

    $response = curl_exec($curl);
    if($response === false)
        {
            echo "Error occured";
        }
    echo $response;

    return;
}
if ($method === "GET" && $uri === "/api/properties") {
    $controller->index();
    return;
}
if ($method === "POST" && $uri === "/api/properties") {
    $controller->store();
    return;
}

if ($method === "GET" && preg_match("#^/api/properties/(\d+)$#", $uri, $matches)) {
    $controller->show((int) $matches[1]);
    return;
}
if ($method === "PATCH" && preg_match("#^/api/properties/(\d+)$#", $uri, $matches)) {
    $controller->update((int) $matches[1]);
    return;
}
if (
    $method === "DELETE" &&
    preg_match("#^/api/properties/(\d+)$#", $uri, $matches)
) {
    $controller->destroy((int) $matches[1]);
    return;
}

http_response_code(404);

header("Content-Type: application/json");

echo json_encode([
    "success" => false,
    "message" => "Endpoint not found",
    "data" => null
]);