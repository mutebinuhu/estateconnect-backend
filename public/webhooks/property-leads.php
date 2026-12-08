<?php
require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use App\Classes\Database;
use App\Repositories\WebhookRepository;
header('Content-Type:application/json');
$payload = file_get_contents("php://input");

/*$secret = "estateconnect_webhook_secret_2026";
$recievedSignature = $_SERVER["HTTP_X_WEBHOOK_SIGNATURE"] ?? "";
$expectedSignature = hash_hmac('sha256', $payload, $secret);

if(!hash_equals($expectedSignature, $recievedSignature))
    {
        http_response_code(401);
        echo json_encode([
            "success"=>false,
            "message"=>"Invalid Webhook Signature"
        ]);

        exit();
    }
*/
try {
    $data = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
    if (
    !is_array($data) ||
    empty($data['event_id']) ||
    empty($data['event'])
) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Missing required event information'
    ]);

    exit;
}
$root = dirname(__DIR__, 2);

Dotenv::createImmutable($root)->load();

$database = new Database();

$repository = new WebhookRepository($database);
$eventId = $data['event_id'];
$eventType = $data['event'];

if ($repository->exists($eventId)) {
    echo json_encode([
        'success' => true,
        'message' => 'Event already processed',
        'duplicate' => true
    ]);

    exit;
}

$repository->save($eventId, $eventType, $data);

} catch (\JsonException $e) {
    http_response_code(400);
    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Json"
    ]);
    exit;
}
echo json_encode([
    "success"=>true,
        'event' => $data['event'],
    'lead_id' => $data['lead_id'],
    'customer_name' => $data['customer_name']
]);