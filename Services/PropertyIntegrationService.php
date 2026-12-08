<?php
namespace App\Services;

use App\Interfaces\PropertyProviderInterface;

class PropertyIntegrationService
{
    public function __construct(private PropertyProviderInterface $provider)
    {
       
    }

    public function importProperties():array
    {
        $properties = $this->provider->getProperties();
        return $properties;
    }
}