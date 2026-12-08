<?php
namespace App\Services\Mappers;
use App\DTO\PropertyDTO;
class PropertyMapper{
    public function toDto(array $data):PropertyDTO
    {
        return new PropertyDTO
        (
            (int) $data['property_id'],
            $data['title'],
            (float) $data['price'],
            $data['currency'],
            $data['location'],
            (int) $data['bedrooms']
        );
    }
}