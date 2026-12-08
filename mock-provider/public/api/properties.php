<?php

header('Content-Type: application/json');

$properties = [
    [
    'property_id' => 101,
    'title' => 'Luxury Apartment',
    'price' => 250000,
    'currency' => 'AED',
    'location' => 'Al Reem Island',
    'bedrooms' => 2
],
[
    'property_id' => 102,
    'title' => 'Modern Villa',
    'price' => 850000,
    'currency' => 'AED',
    'location' => 'Yas Island',
    'bedrooms' => 4
]
];

echo json_encode($properties);