<?php
namespace App\Tests;

use App\Repositories\LeadRepositoryInterface;
use App\Services\LeadService;
use PHPUnit\Framework\TestCase;

class LeadServiceTest extends TestCase{
    
    public function testItReturnsLeads():void
    {
        $expectedLeads = [
           [ 'id'=>1,
            'name'=>'sarah'
            ],
             [ 'id'=>2,
            'name'=>'Abdul'
            ]
        ];
        $respository = $this->createMock(LeadRepositoryInterface::class);
        $respository->expects($this->once())
                    ->method('getAll')
                    ->willReturn($expectedLeads);

        $service = new LeadService($respository);
        $actualLeads = $service->getLeads();
        $this->assertSame($expectedLeads, $actualLeads);
        
    }
}