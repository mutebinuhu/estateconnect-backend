<?php
namespace App\Repositories;

use App\Classes\Database;
use PDO;
class WebHookRepository{
    /**
     * An event fails and is marked failed.



Its error is recorded.



A retry time is scheduled.



Once that time arrives, the event becomes eligible again.



claimEvent() claims it and increments the attempt count.



The worker can attempt processing again.
     */
    private PDO $pdo;

    public function __construct(Database $database)
    {
        $this->pdo = $database->connect();
    }

    public function exists(string $event_id):bool
    {
        $sql = "SELECT COUNT(*) FROM webhook_events WHERE event_id = :event_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "event_id"=>$event_id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function save(string $eventId, string $eventType, array $payload): bool
    {
        $sql = "INSERT INTO webhook_events(event_id, event_type, payload) VALUES(:event_id, :event_type, :payload)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "event_id"=>$eventId,
            "event_type"=>$eventType,
            "payload"=>json_encode($payload)
        ]);
    }
//retry
    public function getPendingEvents():array
    {
        $sql = "SELECT * FROM webhook_events WHERE status = 'pending' ORDER BY id  ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //claim event to stop it from being re-processed
    public function claimEvent(int $id):bool
    {
        $sql = "UPDATE webhook_events
        SET status = 'processing',
            attempts = attempts + 1,
            last_error = NULL,
            next_retry_at = NULL
        WHERE id = :id
        AND (
            status = 'pending'
            OR (
                status = 'failed'
                AND next_retry_at <= NOW()
                AND attempts < 5
            )
        )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "id"=>$id
        ]);
        return $stmt->rowCount() === 1;
    }
    //markAs Processed
    public function markAsProcessed(int $id):bool
    {
        $sql = "UPDATE webhook_events SET status='processed', last_error = NULL, next_retry_at = NULL 
        WHERE id = :id AND status = 'processing'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "id"=>$id
        ]);
        return $stmt->rowCount() === 1;
    }
    //Handling failed processing
    public function markAsFailed(int $id, string $error, ?string $nextRetryAt):bool
    {
         $sql = "UPDATE webhook_events
            SET status = 'failed',
                last_error = :error,
                next_retry_at = :next_retry_at
            WHERE id = :id
            AND status = 'processing'";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'id' => $id,
                'error' => $error,
                'next_retry_at' => $nextRetryAt
            ]);

            return $stmt->rowCount() === 1;
    }
    //Retrieving events ready for retry
    public function getEventsReadyForRetry(): array
            {
                $sql = "SELECT *
                        FROM webhook_events
                        WHERE status = 'failed'
                        AND next_retry_at <= NOW()
                        AND attempts < 5
                        ORDER BY next_retry_at ASC";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
//Moving exhausted events to dead-letter
    public function movetoDeadLetter():int
    {
        $sql = "UPDATE webhook_events SET status = 'dead_letter', next_retry_at = NULL WHERE status = 'failed' AND attempts >= 5";
            $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->rowCount();

    }
//Permanent Failures/errors moved to Dead Letter Straight away
public function markAsPermanentlyFailed(int $id, string $error):bool
{
    $sql = "UPDATE webhook_events
            SET status = 'dead_letter',
                last_error = :error,
                next_retry_at = NULL
            WHERE id = :id
            AND status = 'processing'";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        "id"=>$id,
        "error"=>$error
    ]);
    
    return $stmt->rowCount() === 1;

}

}