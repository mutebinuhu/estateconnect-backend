<?php
namespace App\tests;

use App\Classes\LeadValidator;
use App\Repositories\LeadRepositoryInterface;
use App\Services\LeadService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class LeadServiceTest extends TestCase
{
    /**
     * 
     * public function testGetLeadsReturnsLeads():void
    {
        //arrange
        $expectedLeads = [
            ['id'=>1, 'name'=>'Ahmed'],
            ['id'=>2, 'name'=>'Sarah']
        ];
        $repository = $this->createMock(
             LeadRepositoryInterface::class
        );
        $repository->expects($this->once())
                    ->method('getAll')
                    ->willReturn($expectedLeads);
        //act            
        $service = new LeadService($repository);
        $actualLeads = $service->getLeads();
        //assert
        $this->assertSame($expectedLeads, $actualLeads);
    
    }

     */
    public function testInvalidIdThrowsException():void
    {
        $this->expectException(InvalidArgumentException::class);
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