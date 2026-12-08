<?php

use App\Classes\Database;

require_once "./Classes/Database.php";
$database = new Database();
$pdo = $database->connect();

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $errors = [];
        $title = $_POST["title"] ?? "";
        $price = (int) $_POST["price"] ?? "";
        $location = $_POST["location"] ?? "";
        $status ="available";
        if(trim($title) == "" || !is_string($title))
            {
                $errors["title"] = "Title is required and should be a string";
            }
        if($price <= 0 || !is_int($price))
            {
                $errors["price"] = "Price is required and shouldnt be lessthan 0";
            }
        if(trim($location) == "" || !is_string($location))
            {
                 $errors["location"] = "Location is required and should be a string";
            }
        if(!empty($errors))
            {
               echo json_encode($errors, JSON_PRETTY_PRINT);
               exit();
            } 
        try {
            
        $sql = "INSERT INTO properties(title,price,location,status) VALUES (?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$title,$price,$location,$status]);
        if($success)
            {
                $rowCount = $stmt->rowCount();
                echo "Affected Rows ". $rowCount;
                echo "<br>";
                echo "Last Insert :". $lastInsert = $pdo->lastInsertId();
            }
        
        } catch (\Exception $e) {
            
            echo "Error:". $e->getMessage();

        }
        
    }