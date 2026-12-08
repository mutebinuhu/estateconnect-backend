<?php
namespace App\Adapters;

use App\Interfaces\PropertyProviderInterface;
use App\Services\Mappers\PropertyMapper;
use App\Services\PropertyValuationClient;

class ProviderAAdapter implements PropertyProviderInterface
{
    public function __construct(private PropertyValuationClient $client, private PropertyMapper $mapper )
    {
       
    }
    public function getProperties():array
    
    {
        $properties = $this->client->getProperties();
        $mappedProperties = []; 
        foreach ($properties as $property) {
           $mappedProperties[] = $this->mapper->toDto($property);
        }

        return $mappedProperties;
    }
}