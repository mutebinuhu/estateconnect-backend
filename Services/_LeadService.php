<?php
namespace App\Services;

use App\Repositories\LeadRepositoryInterface;

class LeadService {
    public function __construct(private LeadRepositoryInterface $repo)
    {
    }

   public function getLeads():array
    {
      

        return $this->repo->getAll();

     
    }
    public function getLeadsByStatus(string $status):array
    {
        $sql = "SELECT * FROM leads WHERE status = :status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":status", $status, \PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
} 