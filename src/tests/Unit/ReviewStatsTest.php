<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests average rating calculation and sort order logic in isolation (no DB).
 */
class ReviewStatsTest extends TestCase
{
    public function testAverageRatingCalculation(): void
    {
        $ratings = [5, 4, 3, 4, 5];
        $average = array_sum($ratings) / count($ratings);

        $this->assertEqualsWithDelta(4.2, $average, 0.0001);
    }

    public function testAverageOfSingleRating(): void
    {
        $this->assertEqualsWithDelta(3.0, array_sum([3]) / count([3]), 0.0001);
    }

    public function testStatsSortedByAverageRatingDescending(): void
    {
        $stats = [
            ['companyName' => 'Közepes Bt.', 'avgRating' => '3.5000'],
            ['companyName' => 'Legjobb Kft.', 'avgRating' => '4.8000'],
            ['companyName' => 'Jó Zrt.', 'avgRating' => '4.1000'],
        ];

        // Simulate what the ORDER BY avgRating DESC query produces
        usort($stats, static fn (array $a, array $b) => $b['avgRating'] <=> $a['avgRating']);

        $this->assertSame('Legjobb Kft.', $stats[0]['companyName']);
        $this->assertSame('Jó Zrt.', $stats[1]['companyName']);
        $this->assertSame('Közepes Bt.', $stats[2]['companyName']);
    }

    public function testRatingDistributionSumsToTotalReviewCount(): void
    {
        $ratings = [5, 5, 4, 3, 5, 1, 2, 4];
        $distribution = array_fill(1, 5, 0);

        foreach ($ratings as $r) {
            ++$distribution[$r];
        }

        $this->assertSame(count($ratings), array_sum($distribution));
        $this->assertSame(3, $distribution[5]);
        $this->assertSame(2, $distribution[4]);
        $this->assertSame(1, $distribution[3]);
        $this->assertSame(1, $distribution[2]);
        $this->assertSame(1, $distribution[1]);
    }
}
