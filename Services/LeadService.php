<?php
namespace App\Services;
use App\Repositories\LeadRepositoryInterface;

class LeadService{
    public function __construct(private LeadRepositoryInterface $repo)
    {
       
    }
    public function getLeads() : array
    {
        return $this->repo->getAll();
    }
}