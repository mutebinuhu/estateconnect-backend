<?php
namespace App\Repositories;
use PDO;
use App\Repositories\LeadRepositoryInterface;
class MySQLLeadRepository implements LeadRepositoryInterface      
{
    public function __construct(private PDO $pdo)
    {
        
    }


    public function getAll(): array
    {
        $sql = "SELECT * FROM leads";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $leads = $stmt->fetchAll();
        return $leads;
    }
}