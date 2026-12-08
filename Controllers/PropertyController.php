<?php
namespace App\Controllers;

use App\Repositories\PropertyRepository;

class PropertyController{

public function __construct(private PropertyRepository $repository)
{
    
}

public function index():void
{
    $properties = $this->repository->getAll();

    http_response_code(200);

    header("Content-Type: application/json");

    echo json_encode([
        "success"=>true,
        "message"=>"Properties Retrieved SuccessFully",
        "data"=>$properties
    ]);
}

public function show(int $id): void
{
    $property = $this->repository->getById($id);
    if($property == null)
        {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                "success"=>false,
                "message"=>"Property Not Found",
                "data"=>[]
            ]);

            return ;
        }

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
                "success"=>true,
                "message"=>"Property Retrieved",
                "data"=>$property
            ]);
}
public function store():void
{
    header('Content-Type: application/json');
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
   
    //vaildate JSON
    if(json_last_error() !== JSON_ERROR_NONE || !is_array($data))
        {
            http_response_code(400);
            echo json_encode([
                "success"=>false,
                "message"=>"Invalid JSON",
                "data"=>null
            ]);
            
            return ;
        }

        //check required fields

        $requiredFields = [
            "title",
        "property_type",
        "location",
        "price",
        "agent_id"
        ];
        foreach ($requiredFields as $field) {
            if(!isset($data[$field]) || $data[$field] === "")
                {
                    http_response_code(422);
                    echo json_encode([
                        "success"=>false,
                        "message"=>"Missing Required Field ". $field,
                        "data"=>null
                    ]);
                    return;
                }
        }

        //validate the price
        if(!is_numeric($data["price"]) || $data["price"] <= 0)
            {
                http_response_code(422);
                echo json_encode([
                    "success"=>false,
                    "message"=>"Price must be an integer greater than 0",
                    "data"=>null
                ]);
                return ;
            }
        if(filter_var($data["agent_id"], FILTER_VALIDATE_INT) === false || (int) $data["agent_id"] <=0)
            {
                   echo json_encode([
                    "success" => false,
                    "message" => "Agent ID must be a positive integer",
                    "data" => null
                ]);
                return ;
            }

            $data["price"] = (int) $data["price"];
            $data["agent_id"] = (int) $data["agent_id"];

            if (!$this->repository->getAgentById($data["agent_id"])) {
                http_response_code(422);

                echo json_encode([
                    "success" => false,
                    "message" => "The selected agent does not exist",
                    "data" => null
                ]);

                return;
            }

            $id = $this->repository->create($data);

            http_response_code(201);

            echo json_encode([
            "success" => true,
            "message" => "Property Created",
            "data" => [
                "id"=>$id
            ]
        ]);
}

public function update(int $id):void
{
    
    header("Content-Type: application/json");

    $property = $this->repository->getById($id);

    if ($property === null) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Property not found",
            "data" => null
        ]);

        return;
    }

    // Read the incoming request body
$input = file_get_contents("php://input");

// Convert JSON into a PHP associative array
$data = json_decode($input, true);

// Check whether the JSON is valid
if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON data",
        "data" => null
    ]);

    return;
}

// Reject an empty request body
if (empty($data)) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "No update data provided",
        "data" => null
    ]);

    return;
}
// Fields the client is allowed to update
$allowedFields = [
    "title",
    "property_type",
    "location",
    "price",
    "status",
    "agent_id"
];

// Reject fields that are not allowed
$invalidFields = array_diff(
    array_keys($data),
    $allowedFields
);

if (!empty($invalidFields)) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid fields supplied",
        "invalid_fields" => array_values($invalidFields),
        "data" => null
    ]);

    return;
}

// Validate title if supplied
if (array_key_exists("title", $data)) {
    if (!is_string($data["title"]) || trim($data["title"]) === "" || strlen($data["title"]) > 150) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Title must be a non-empty string of up to 150 characters",
            "data" => null
        ]);

        return;
    }

    $data["title"] = trim($data["title"]);
}

// Validate property type if supplied
if (array_key_exists("property_type", $data)) {
    if (!is_string($data["property_type"]) || trim($data["property_type"]) === "" || strlen($data["property_type"]) > 50) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Property type must be a non-empty string of up to 50 characters",
            "data" => null
        ]);

        return;
    }

    $data["property_type"] = trim($data["property_type"]);
}

// Validate location if supplied
if (array_key_exists("location", $data)) {
    if (!is_string($data["location"]) || trim($data["location"]) === "" || strlen($data["location"]) > 150) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Location must be a non-empty string of up to 150 characters",
            "data" => null
        ]);

        return;
    }

    $data["location"] = trim($data["location"]);
}
// Validate price if supplied
if (array_key_exists("price", $data)) {
    if (!is_numeric($data["price"]) || $data["price"] <= 0) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Price must be a number greater than zero",
            "data" => null
        ]);

        return;
    }

    $data["price"] = (float) $data["price"];
}

// Validate status if supplied
if (array_key_exists("status", $data)) {
    $allowedStatuses = [
        "available",
        "pending",
        "sold"
    ];

    if (!is_string($data["status"]) || !in_array($data["status"], $allowedStatuses, true)) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Invalid property status. Allowed values: available, pending, sold",
            "data" => null
        ]);

        return;
    }
}
// Validate agent ID if supplied
if (array_key_exists("agent_id", $data)) {
    if (
        filter_var($data["agent_id"], FILTER_VALIDATE_INT) === false ||
        (int) $data["agent_id"] <= 0
    ) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Agent ID must be a positive integer",
            "data" => null
        ]);

        return;
    }

    $data["agent_id"] = (int) $data["agent_id"];

    // Check whether the agent exists
    if (!$this->repository->getAgentById($data["agent_id"])) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "The selected agent does not exist",
            "data" => null
        ]);

        return;
    }
}
// Save the changes
$this->repository->update($id, $data);

// Retrieve the updated property
$updatedProperty = $this->repository->getById($id);

// Return the updated property
http_response_code(200);

echo json_encode([
    "success" => true,
    "message" => "Property updated successfully",
    "data" => $updatedProperty
]);
   
}
public function destroy(int $id): void
{
    header("Content-Type: application/json");

    // Check whether the property exists
    $property = $this->repository->getById($id);

    if ($property === null) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Property not found",
            "data" => null
        ]);

        return;
    }

    // Delete the property
    $this->repository->delete($id);

    // Return successful deletion response
    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => "Property deleted successfully",
        "data" => null
    ]);
}
}