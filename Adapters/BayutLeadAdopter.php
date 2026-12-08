<?php
namespace App\Adopters;
use App\Interfaces\LeadAdaptorInterface;
require_once "./Interfaces/LeadAdaptorInterface.php";

class BayutLeadAdopter implements LeadAdaptorInterface
{
    
    public function adopter(array $externalLead): array
    {
        return[
            "name"=>$externalLead["customer_name"],
            "phone"=>$externalLead["phone_number"]
        ];
    }
}