<?php
namespace App\Classes;
class Database {
    private string $host;
    private string $dbname;
    private string $port;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = $_ENV["DB_HOST"];
        $this->port = $_ENV["DB_PORT"];
        $this->dbname = $_ENV["DB_NAME"];
        $this->username = $_ENV["DB_USERNAME"];
        $this->password = $_ENV["DB_PASSWORD"];
    }
    public function connect():\PDO
    {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new \PDO($dsn, $this->username, $this->password, [
                \PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC
            ]);
            
        return $pdo;

        } catch (\PDOException $e) {
          
        error_log($e->getMessage());
        throw $e;
        }
    }
}