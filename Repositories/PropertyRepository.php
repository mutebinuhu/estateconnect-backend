<?php
namespace App\Repositories;

use App\Classes\Database;

class PropertyRepository{
  public function __construct(private Database $database) {
    
    }

public function getAll(): array
{
    $pdo = $this->database->connect();
    $sql = "SELECT * FROM properties";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
    
}

public function getById(int $id): ?array
{
    $pdo = $this->database->connect();
    $sql = "SELECT * FROM properties WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "id"=>$id
    ]);
    $property = $stmt->fetch();
    return $property ?: null;
}

public function create(array $data):int
{
    $pdo = $this->database->connect();
    $sql = "INSERT INTO properties(title, property_type, location, price, status, agent_id)
            VALUES
            (:title, :property_type, :location, :price, :status, :agent_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "title" => $data["title"],
        "property_type" => $data["property_type"],
        "location" => $data["location"],
        "price" => $data["price"],
        "status" => $data["status"] ?? "available",
        "agent_id" => $data["agent_id"]
    ]);

    return (int) $pdo->lastInsertId();

}
public function getAgentById(int $id):bool
{
    $pdo = $this->database->connect();
    $sql = "SELECT id FROM agents WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "id"=>$id
    ]);
    return $stmt->fetch() !== false;
}

public function update(int $id, array $data):bool
{
    $pdo = $this->database->connect();
    // Only allow these fields to be updated
    $allowedFields = [
        "title",
        "property_type",
        "location",
        "price",
        "status",
        "agent_id"
    ];

    $updates = array_intersect_key(
        $data,
        array_flip($allowedFields)
    );
     // Stop if there is nothing to update
    if (empty($updates)) {
        return false;
    }
        // Build the SQL SET section
    $setParts = [];
       foreach (array_keys($updates) as $field) {
        $setParts[] = "$field = :$field";
    }

    $sql = "UPDATE properties SET "
        . implode(", ", $setParts)
        . " WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $updates["id"] = $id;

    return $stmt->execute($updates);

}

public function delete(int $id): bool
{
    $pdo = $this->database->connect();

    $sql = "DELETE FROM properties WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        "id" => $id
    ]);
}
}