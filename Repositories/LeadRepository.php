<?php
namespace App\Repositories;

use App\Classes\Database;
use PDO;

class LeadRepository {
    private PDO $pdo;
    public function __construct(Database $database)
    {
        $this->pdo = $database->connect();
    }
    public function createLead(array $data):bool
    {
        try {
            $sql = "INSERT INTO leads (  
                provider,
                external_lead_id,
                customer_name,
                phone,
                email,
                message
            ) VALUES (
                :provider,
                :external_lead_id,
                :customer_name,
                :phone,
                :email,
                :message
            
            )
            ON DUPLICATE KEY UPDATE id = id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                "provider"=>"property_finder",
                  'external_lead_id' => $data['lead_id'],
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'message' => $data['message'] ?? null
            ]);
        } catch (\PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

}