<?php

namespace Tests\Unit;

use App\Services\ServiceCostCalculator;
use InvalidArgumentException;
use Tests\TestCase;

class ServiceCostCalculatorTest extends TestCase
{
    public function test_it_calculates_total_price_and_duration_from_selected_services(): void
    {
        $services = [
            (object) ['price' => 35000, 'duration_minutes' => 30],
            (object) ['price' => 20000, 'duration_minutes' => 20],
        ];
        $calculator = new ServiceCostCalculator();

        self::assertSame(55000, $calculator->total($services));
        self::assertSame(50, $calculator->duration($services));
    }

    public function test_it_rejects_empty_service_selection(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new ServiceCostCalculator())->total([]);
    }

    public function test_it_rejects_negative_service_prices(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new ServiceCostCalculator())->total([(object) ['price' => -1]]);
    }
}
