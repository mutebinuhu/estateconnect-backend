<?php
namespace App\Adapters;

use App\Interfaces\PropertyProviderInterface;
use App\Services\Mappers\ProviderBMapper;


class ProviderBAdapter implements PropertyProviderInterface
{
    public function __construct(Private ProviderBMapper $mapper)
    {
    }

    public function getProperties(): array
    {

  // Temporary sample response from Provider B.
        $properties = [
            [
                'id' => 201,
                'property_name' => 'Luxury Apartment',
                'asking_price' => 250000,
                'currency_code' => 'AED',
                'area' => 'Al Reem Island',
                'bedroom_count' => 2
            ]
        ];

        $mappedItems = [];
        foreach($properties as $property)
            {
                $mappedItems[] = $this->mapper->toDto($property);
            }
            return $mappedItems;

    }
        
    
}