<?php

namespace App\Services;

use GuzzleHttp\Client;

class PropertyValuationClient
{
    private Client $client;

    public function __construct(private PropertyResponseValidator $validator)
    {
        $this->client = new Client([
            'base_uri' => 'http://localhost:8882/',
            'timeout' => 10
        ]);
        
    }
    public function getProperties():array
    {
        $response = $this->client->get("api/properties.php");
        $data  = json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
        if(!is_array($data))
            {
                throw new \RuntimeException('Invalid JSON');
            }
            foreach ($data  as $property) {
                $validation = $this->validator->validate($property);
                  if(!$validation['valid'])
                {
                    throw new \RuntimeException(
                    'Property data validation failed: ' .
                    implode(', ', $validation['errors'])
                );
                }
            }
          
            return $data;
    }
}