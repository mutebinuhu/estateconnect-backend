<?php
namespace App\Classes;
class CalculateDiscount {
    public function calculate(int $total, int $discount ):int
    {
        return $total-$discount;
    }
        public function subtract(int $a, int $b):int
    {
         return $a - $b;
    }
}