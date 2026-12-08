<?php
namespace App\Tests;

use App\Classes\Database;
use PHPUnit\Framework\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function testItConnectsToDatabase():void
    {
        $database  = new Database("realestate_test");
        $pdo =  $database->connect();
        var_dump($pdo);
        $this->assertInstanceOf(\PDO::class, $pdo);
    }

    public function testDatabaseCanExecuteQuery():void{
        $database = new Database("realestate_test");
        $pdo = $database->connect();

        $sql = "SELECT 1 AS result";
        $stmt = $pdo->query($sql);
        $result = $stmt->fetch();
        $actualResult = $result["result"];

        $this->assertSame(1, (int) $actualResult);

    }
}