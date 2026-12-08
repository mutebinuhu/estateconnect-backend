<?php
namespace App\Classes;
class MockValuationClient
{
    public function getValuationProvider() : array {
        
    $token = $_ENV["MOCK_PROVIDER_TOKEN"] ?? "";
  
    if(!$token)
        {
            throw new \RuntimeException("Provider token is not configured.");
            exit;
        }
    $ch = curl_init("http://localhost:8890/");
    curl_setopt_array($ch, [
 
        CURLOPT_RETURNTRANSFER=>true,
        CURLOPT_HTTPHEADER=>[
            'Authorization: Bearer '.$token,
            'Accept: application/json'
        ],
        CURLOPT_TIMEOUT=>10
    ]);
    $response = curl_exec($ch);
    
    if($response === false)
        {   
            $error = curl_error($ch);
       
            throw new \RuntimeException('Provider request failed: ' . $error);
        }

            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

$decodedResponse = json_decode($response, true);

if ($statusCode === 401) {
    throw new \RuntimeException('Provider rejected authentication.');
}

if ($statusCode === 403) {
    throw new \RuntimeException('Provider access denied.');
}

if ($statusCode >= 500) {
    throw new \RuntimeException('Provider server error.');
}

if ($statusCode < 200 || $statusCode >= 300) {
    throw new \RuntimeException('Provider returned an unsuccessful response.');
}

return [
    'status_code' => $statusCode,
    'response' => $decodedResponse
];

    }
}