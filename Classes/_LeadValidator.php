<?php
namespace App\Classes;

use InvalidArgumentException;

class LeadValidator{
    public function validateId(int $id)
    {
        if($id <= 0)
            {
                throw new InvalidArgumentException('Id Cant be leesthan 1');
            }
            return true;
    }
}