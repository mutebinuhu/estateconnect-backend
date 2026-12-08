<?php
use PHPUnit\Framework\TestCase;
class CalculateTest extends TestCase
{
    public function testAddition():void
    {
        $result = 10 + 5;
        $this->assertEquals(15, $result);
    }
}