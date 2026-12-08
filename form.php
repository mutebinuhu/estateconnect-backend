<?php
    if($_SERVER["REQUEST_METHOD"] == "GET")
        {
            $term = $_GET['location'] ?? "";
            
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="GET">
        <div>       <label for="location"></label>
                    <input type="text" value="" name="location" id="location" />

        </div>
        <button type="submit" name="search">Search</button>
    </form>
</body>
</html>