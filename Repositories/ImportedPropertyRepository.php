<?php
namespace App\Repositories;

use App\Classes\Database;
use App\DTO\PropertyDTO;
use PDO;
class ImportedPropertyRepository {
    private PDO $pdo;
    public function __construct(Database $database)
    {
        $this->pdo = $database->connect(); 
    }

    public function exists(string $provider, string $external_property_id):bool
    {
        $sql = "SELECT COUNT(*) FROM imported_properties WHERE provider=:provider AND external_property_id=:external_property_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "provider"=>$provider,
            "external_property_id"=>$external_property_id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function save(string $provider,  PropertyDTO $property):bool
    {
        if($this->exists($provider, (int) $property->id))
            {
                return false;
            }
        
    $sql = "INSERT INTO imported_properties
            (provider, external_property_id, title, price,
             currency, location, bedrooms)
            VALUES
            (:provider, :external_property_id, :title, :price,
             :currency, :location, :bedrooms)";
    $stmt = $this->pdo->prepare($sql);
   return  $stmt->execute([
'provider' => $provider,
        'external_property_id' => (string) $property->id,
        'title' => $property->title,
        'price' => $property->price,
        'currency' => $property->currency,
        'location' => $property->location,
        'bedrooms' => $property->bedrooms
    ]);
    }
}