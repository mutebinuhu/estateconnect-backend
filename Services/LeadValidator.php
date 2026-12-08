<?php
namespace App\Services;

use InvalidArgumentException;

class LeadValidator{
    public function validateId(int $id):bool
    {
        if($id <= 0)
            {
                throw new InvalidArgumentException('Invalid lead ID');
            }
        return true;
    }
}