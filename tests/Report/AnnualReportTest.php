<?php

declare(strict_types=1);

namespace Energietracker\Tests\Report;

use Energietracker\Model\Contract;
use Energietracker\Report\AnnualReport;
use PHPUnit\Framework\TestCase;

class AnnualReportTest extends TestCase
{
    /**
     * Ensures the basic_supply field is included in the annual report.
     */
    public function testGenerateIncludesBasicSupply(): void
    {
        $report = new AnnualReport();
        $contract = $this->createMock(Contract::class);

        $contract->method('getId')->willReturn('c1');
        $contract->method('getDesignation')->willReturn('Strom Grundversorgung');
        $contract->method('getType')->willReturn('electricity');
        $contract->method('isActive')->willReturn(true);
        $contract->method('isBasicSupply')->willReturn(true);

        $result = $report->generate([$contract], 2024);

        $this->assertArrayHasKey('contracts', $result);
        $this->assertCount(1, $result['contracts']);
        $this->assertArrayHasKey('basic_supply', $result['contracts'][0]);
        $this->assertTrue($result['contracts'][0]['basic_supply']);
    }
}
