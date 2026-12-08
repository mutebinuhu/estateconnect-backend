<?php
namespace App\Tests;

use App\Classes\CalculateDiscount;
use PHPUnit\Framework\TestCase;

class CalculateDiscountTest extends TestCase{
    public function testDiscount():void{

        //arreange
        $total = 50000;
        $discount = 10000;

        //act
        $result = new CalculateDiscount();

        //verifiy

        $this->assertSame(40000, $result->calculate($total, $discount));
    }

}