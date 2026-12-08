<?php 
namespace App\Services\Mappers;

use App\DTO\PropertyDTO;

class ProviderBMapper
{
    public function toDto(array $data):PropertyDTO
    {
        return new PropertyDTO(
            (int) $data['id'],
            $data['property_name'],
            (float) $data['asking_price'],
            $data['currency_code'],
            $data['area'],
            (int) $data['bedroom_count']
        );
    }
}