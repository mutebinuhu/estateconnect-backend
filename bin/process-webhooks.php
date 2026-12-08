<?php

require dirname(__DIR__) . '/vendor/autoload.php';
/**
 * 
 * 
 
Property Finder sends a webhook

Incoming lead information



Webhook endpoint receives it

Verifies signature and saves payload



MySQL stores the event
pending



Worker claims the event
processing



LeadRepository creates the lead

Customer information saved in leads



WebhookRepository updates the event
processed
 */
//exponetion
//$retry = 2**($currentAttempt -1);

//exit();
use Dotenv\Dotenv;
use App\Classes\Database;
use App\Exceptions\PermanentWebhookException;
use App\Repositories\LeadRepository;
use App\Repositories\WebhookRepository;

// Load environment variables
$root = dirname(__DIR__);
Dotenv::createImmutable($root)->load();

// Connect to the database
$database = new Database();

// Initialize webhook repository
$repository = new WebhookRepository($database);
$leadRepository = new LeadRepository($database);
// Fetch pending webhook events

$pendingEvents = $repository->getPendingEvents();
$readyForRetry = $repository->getEventsReadyForRetry();
echo count($readyForRetry);
$events = array_merge($pendingEvents, $readyForRetry);
echo "Pending events found: " . count($events) . PHP_EOL;
foreach ($events as $event) {
    echo "Event ID: " . $event['event_id'] . PHP_EOL;
    echo "Event Type: " . $event['event_type'] . PHP_EOL;
    echo "Status: " . $event['status'] . PHP_EOL;
    echo "Attempts: " . $event['attempts'] . PHP_EOL;
    echo "------------------------" . PHP_EOL;
    $id = (int) $event["id"];
    $claimed = $repository->claimEvent($id);

    if (!$claimed) {
        continue;
    }
    $currentAttempt = (int) $event["attempts"] + 1;



   try {
    //code...
     $payload = json_decode($event["payload"],true, 512, JSON_THROW_ON_ERROR);
     if($event["event_type"] !== "lead.created")
        {
            throw new PermanentWebhookException(
                "Unsupported Event". $event["event_type"]
            );
        }
    if(!is_array($payload))
        {
            throw new PermanentWebhookException("Invalid payload structure");
        }
    if(!isset($payload["lead_id"]) || !is_int($payload["lead_id"]) || $payload["lead_id"] <= 0)
        {
            throw new PermanentWebhookException("Missing or invalid lead ID");
        }
    if (
    !isset($payload['customer_name']) ||
    !is_string($payload['customer_name']) ||
    trim($payload['customer_name']) === ''
    ) {
        throw new PermanentWebhookException(
            "Missing or invalid customer name"
        );
    }
    if (
    !isset($payload['phone']) ||
    !is_string($payload['phone']) ||
    trim($payload['phone']) === ''
    ) {
        throw new PermanentWebhookException(
            "Missing or invalid phone number"
        );
    }

    echo "Customer: " . $payload['customer_name'] . PHP_EOL;
    echo "Lead ID: " . $payload['lead_id'] . PHP_EOL;
    echo "Phone: " . $payload['phone'] . PHP_EOL;

    //throw new \RuntimeException("Simulated temporary processing failure");
    //throw new \RuntimeException("Testing exponential backoff");
    $created = $leadRepository->createLead($payload);
    if(!$created)
        {
            throw new \RuntimeException("Lead creation failed");
        }

        //throw new \RuntimeException("Failure after lead creation");
        $markAsProcessed = $repository->markAsProcessed((int)$event["id"]);
     
    if(!$markAsProcessed)
        {
        
        throw new \RuntimeException("Event status update failed");

        }
        echo "Event processed successfully." . PHP_EOL;
   } catch (PermanentWebhookException $e){
        $marked = $repository->markAsPermanentlyFailed($id, $e->getMessage());
      
             if ($marked) {
                echo "Permanent failure: " . $e->getMessage() . PHP_EOL;
                echo "Event moved to dead letter." . PHP_EOL;
            } else {
                echo "Failed to update event status." . PHP_EOL;
            }
   } catch (\Throwable $e) {
            if ($currentAttempt >= 5) {

        $nextRetry = null;

    } else {

        $delayMinutes = 2 ** ($currentAttempt - 1);

        $nextRetry = date(
            "Y-m-d H:i:s",
            strtotime("+{$delayMinutes} minutes")
        );
    }

    $repository->markAsFailed(
        $id,
        $e->getMessage(),
        $nextRetry
    );

    echo "Processing failed." . PHP_EOL;
    echo "Current attempt: " . $currentAttempt . PHP_EOL;

    if ($nextRetry === null) {
        echo "Maximum attempts reached." . PHP_EOL;
    } else {
        echo "Next retry: " . $nextRetry . PHP_EOL;
    }

   }

}
//events that have attempted(5) will be moved to dead letter
$deadLetterCount = $repository->movetoDeadLetter();
echo "Events moved to dead letter: "
    . $deadLetterCount . PHP_EOL;
