<?php
namespace App\Tests;

use App\Classes\Database;
use App\Repositories\MySQLLeadRepository;
use PDOException;
use PHPUnit\Framework\TestCase;

class  MySQLLeadRepositoryTest extends TestCase
{
    public function testGetAllRetrievesLeadsFromDatabase():void
    {
        $database = new Database("realestate_test");
        $pdo = $database->connect();

        $stmt = $pdo->prepare("INSERT INTO leads (client_id, agent_id, message, status)
             VALUES (:client_id, :agent_id, :message, :status)");
        $stmt->execute([
             'client_id' => 101,
            'agent_id' => 201,
            'message' => 'PHPUnit integration test',
            'status' => 'new'
        ]);

        $leadId = (int) $pdo->lastInsertId();

        try{
            $repository = new MySQLLeadRepository($pdo);
            $leads = $repository->getAll();
            $matchingRecord = null;
            foreach ($leads as $lead) {
                if((int) $lead['id'] === $leadId )
                    {
                        $matchingRecord = $lead;
                        break;
                    }
            }
              // Assert: verify the database record was retrieved
              $this->assertNotNull($matchingRecord);
              $this->assertSame('PHPUnit integration test',$matchingRecord['message']);

        }catch(PDOException $e)
        {

        }finally{

            $delete = $pdo->prepare("DELETE FROM leads WHERE id = :id");
            $delete->execute([

                "id"=>$leadId

            ]);
        }
    }
}