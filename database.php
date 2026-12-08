<?php
$host = "127.0.0.1";
$dbname = "real_estate";
$username="root";
$password="root";
try {
    $pdo = new PDO("mysql:host=$host;port=8889;dbname=$dbname", $username,$password);
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
    
  /**
   * $search = "Apertments in Al Reem";

    $sql = "SELECT * FROM properties 
            WHERE MATCH(title, location) 
            AGAINST(? IN NATURAL LANGUAGE MODE)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$search]);
   */
    $sql = "SELECT * FROM properties WHERE agent_id = :agent_id

    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":agent_id", 1, PDO::PARAM_INT);
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

   foreach($properties as $property)
    {
        echo $property['title'] ."--" . $property['location'] .  "<br>";
    }
} catch (\Exception $e) {
   echo "Error: ". $e->getMessage();
    error_log($e->getMessage());
}