<?php
require dirname(__DIR__) . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Classes\Database;
use App\Repositories\WebhookRepository;

$root = dirname(__DIR__, 2);

Dotenv::createImmutable($root)->load();

$database = new Database();
$repository = new WebhookRepository($database);

/*$events = $repository->getPendingEvents();
if(empty($events))
    {
        echo "No Pending Events";
        exit;
    }

$$eventId = $events[0]['id'];
$firstAttempt = $repository->claimEvent($eventId);
$secondAttempt = $repository->claimEvent($eventId);

//$result = $repository->markAsProcessed($eventId);

result = $repository->markAsFailed(
    $eventId,
    "Database connection failed",
    date('Y-m-d H:i:s', strtotime('+5 minutes'))
);

var_dump($result);
*/
//$events = $repository->getEventsReadyForRetry();

$result = $repository->moveToDeadLetter();

var_dump($result);

