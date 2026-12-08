<?php

use App\Classes\Database;

require_once "./Classes/Database.php";
if($_SERVER["REQUEST_METHOD"]=="GET")
    {
        $location = $_GET["location"] ?? "";

        $page = $_GET["page"] ?? 1;
        $limit = 5;
        $trimLocation = "";
        $errors = [];
            if (!is_string($location)) {
                $errors["location"] = "Location must be a string";
            } else {
                $trimLocation = trim($location);

                if ($trimLocation === "") {
                    $errors["location"] = "Location is required";
                }
            }

    
        $validatedPage = filter_var($page, FILTER_VALIDATE_INT);
        if($validatedPage === false || $validatedPage < 1 )
            {
                $page = 1;
            }else{
                $page = $validatedPage;
            }
    
            $offset = ($page -1) * $limit;
        if(empty($errors))
            {
            header('Content-Type:application/json');
            try {
                $database = new Database();
            $pdo = $database->connect();
            $sql = "SELECT id, title,location,price from properties WHERE location=:location ORDER BY id DESC LIMIT :limit OFFSET :offset"; 
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":location", $trimLocation, PDO::PARAM_STR);
            $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
            $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
            $stmt->execute();
            $properties = $stmt->fetchAll();
                echo json_encode([
                 "page" => $page,
                "limit" => $limit,
                "offset" => $offset,
                "properties" => $properties
            ], JSON_PRETTY_PRINT);
          
            } catch (\PDOException $e) {
                error_log($e->getMessage());
            }

        
            }else{

            header('Content-Type:application/json');
            echo json_encode($errors, JSON_PRETTY_PRINT);
            }

    }else{
          http_response_code(405);
            header('Content-Type: application/json');

    echo json_encode([
        "error" => "Method not allowed"
    ]);
    }