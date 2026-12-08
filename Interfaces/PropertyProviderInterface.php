<?php
namespace App\Interfaces;
use App\DTO\PropertyDTO;
interface PropertyProviderInterface
{

     /**
     * @return PropertyDTO[]
     */
    public function getProperties():array;
}