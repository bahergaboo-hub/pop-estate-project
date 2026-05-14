<?php

namespace Tests\Unit;

use App\Services\RoiCalculatorService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RoiCalculatorTest extends TestCase
{
    #[Test]
    public function it_calculates_roi_and_cap_rate_with_expected_precision(): void
    {
        $service = new RoiCalculatorService;

        $result = $service->calculate(500000, 100000, 4500, 1000);

        $this->assertSame(42000.0, $result['annual_net_income']);
        $this->assertSame(100000.0, $result['total_investment']);
        $this->assertSame(42.0, $result['roi_percent']);
        $this->assertSame(8.4, $result['cap_rate_percent']);
    }

    #[Test]
    public function it_handles_zero_down_payment_without_dividing_by_zero(): void
    {
        $service = new RoiCalculatorService;

        $result = $service->calculate(500000, 0, 4500, 1000);

        $this->assertSame(0.01, $result['total_investment']);
        $this->assertSame(420000000.0, $result['roi_percent']);
        $this->assertSame(8.4, $result['cap_rate_percent']);
    }
}
