<?php

declare(strict_types=1);

namespace Energietracker\Report;

use Energietracker\Model\Contract;

/**
 * Erstellt die Daten für den Jahresbericht.
 */
class AnnualReport
{
    /**
     * @param Contract[] $contracts
     * @param int $year
     * @return array
     */
    public function generate(array $contracts, int $year): array
    {
        $report = [
            'year' => $year,
            'contracts' => [],
        ];

        foreach ($contracts as $contract) {
            $report['contracts'][] = [
                'id' => $contract->getId(),
                'designation' => $contract->getDesignation(),
                'type' => $contract->getType(),
                'active' => $contract->isActive(),
                'basic_supply' => $contract->isBasicSupply(),
            ];
        }

        return $report;
    }
}
