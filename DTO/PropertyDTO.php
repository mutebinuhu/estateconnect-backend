<?php
namespace App\DTO;
class PropertyDTO{
    public function __construct(
        public int $id,
        public string $title,
        public float $price,
        public string $currency,
        public string $location,
        public int $bedrooms
        )
    {
    }
}