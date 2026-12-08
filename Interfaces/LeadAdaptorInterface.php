<?php
namespace App\Interfaces;
interface LeadAdaptorInterface{
    public function adopter(array $externalLead):array;
}