<?php
namespace App\Tests;

use App\Services\LeadValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class LeadValidatorTest extends TestCase
{
      public function testInvalidIdThrowsException():void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid lead ID');
        $service = new LeadValidator();
        $service->validateId(0);
        
    }
    public function testValidIdReturnsTrue():void
    {
        $service = new LeadValidator();
        $expected = $service->validateId(10);
        $this->assertTrue($expected);
    }
}