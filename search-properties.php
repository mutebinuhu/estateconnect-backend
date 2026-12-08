<?php

use App\Classes\Database;

require_once "./Classes/Database.php";
$database = new Database();
try {

   $errors = [];
   $location =  trim($_GET["location"]  ?? "");
   $max_price = $_GET["max_price"] ?? "";
   $page =  $_GET["page"] ?? 1;
   $limit = 5;
   $validatePage = filter_var($page, FILTER_VALIDATE_INT);

   if($validatePage === false || $validatePage < 1)
    {
        $page = 1;
    }else{
        $page = $validatePage;
    }

    $offset = ($page -1) * $limit;
    
   if($location ==="")
    {
        $errors["location"]='Location is required';
        //exit();
    }
  if (!is_numeric($max_price) || $max_price <= 0) {
    $errors["max_price"] = "Enter a valid price greater than zero.";
    }
    if(empty($errors))
        {
   //echo "Database Connected";
   $pdo = $database->connect();
   $sql = "SELECT * FROM properties WHERE location = :location AND price <= :max_price";
   $stmt = $pdo->prepare($sql);
   $stmt->bindValue(":location", $location, PDO::PARAM_STR);
   $stmt->bindValue(":max_price", $max_price);
   $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
   $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
   $stmt->execute();
   $properties = $stmt->fetchAll();
 
   header('Content-Type: application/json');
   echo json_encode($properties, JSON_PRETTY_PRINT);
        }else{
             header('Content-Type: application/json');
        echo json_encode([
            "errors"=>$errors
        ], JSON_PRETTY_PRINT);

        }
      


} catch (\PDOException $e) {
    error_log($e->getMessage());
    echo "Error : Something Went Wrong";
}