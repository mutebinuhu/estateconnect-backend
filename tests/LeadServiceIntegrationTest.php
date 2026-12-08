<?php
namespace App\Tests;

use App\Classes\Database;
use App\Repositories\MySQLLeadRepository;
use App\Services\LeadService;
use PHPUnit\Framework\TestCase;

class LeadServiceIntegrationTest extends TestCase
{
    public function testItSavesToDB():void{
    

        try {
                $database = new Database("realestate_test");
        $pdo = $database->connect();
        $stmt = $pdo->prepare("INSERT INTO leads (client_id, agent_id, message, status)
             VALUES (:client_id, :agent_id, :message, :status)");
        $stmt->execute([
          'client_id' => 102,
            'agent_id' => 202,
            'message' => 'PHPUnit integration test Two',
            'status' => 'new'  
        ]);

        $leadId = $pdo->lastInsertId();
            $repo = new MySQLLeadRepository($pdo);

            $leadService = new LeadService($repo);
            $leads = $leadService->getLeads();

            $matching = null;
            foreach ($leads as $lead) {
                if((int) $lead["id"] === (int) $leadId)
                    {   
                        $matching = $lead;
                        break;
                    }
            }
            $this->assertNotNull($matching);
            $this->assertSame('PHPUnit integration test Two', $matching['message']);


        }finally{
            $delete = $pdo->prepare("DELETE FROM leads WHERE id = :id");
            $delete->execute([
                "id"=>$leadId
            ]);
        }
    }
}