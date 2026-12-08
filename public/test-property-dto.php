<?php
require dirname(__DIR__) . '/vendor/autoload.php';
use App\DTO\PropertyDTO;
$property = new PropertyDTO(    101,
    'Luxury Apartment',
    250000,
    'AED',
    'Al Reem Island',
    2
    );
   header('Content-Type: application/json');

echo json_encode($property, JSON_PRETTY_PRINT);
