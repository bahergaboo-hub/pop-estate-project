<?php

namespace Tests\Unit;

use App\Services\MortgageCalculatorService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MortgageCalculatorTest extends TestCase
{
    #[Test]
    public function it_calculates_a_zero_interest_mortgage_correctly(): void
    {
        $service = new MortgageCalculatorService;

        $result = $service->calculate(120000, 0, 1);

        $this->assertSame(10000.0, $result['monthly_payment']);
        $this->assertSame(0.0, $result['total_interest']);
        $this->assertSame(120000.0, $result['schedule'][0]['starting_balance']);
        $this->assertSame(10000.0, $result['schedule'][0]['principal']);
        $this->assertSame(0.0, $result['schedule'][11]['balance']);
    }

    #[Test]
    public function it_generates_standard_principal_and_interest_rows(): void
    {
        $service = new MortgageCalculatorService;

        $result = $service->calculate(300000, 6, 30);

        $this->assertEqualsWithDelta(1798.65, $result['monthly_payment'], 0.01);
        $this->assertEqualsWithDelta(1500.0, $result['schedule'][0]['interest'], 0.01);
        $this->assertEqualsWithDelta(298.65, $result['schedule'][0]['principal'], 0.01);
        $this->assertEqualsWithDelta(299701.35, $result['schedule'][0]['balance'], 0.01);
        $this->assertCount(360, $result['schedule']);
    }

    #[Test]
    public function it_keeps_the_balloon_payment_at_the_end_of_the_schedule(): void
    {
        $service = new MortgageCalculatorService;

        $result = $service->calculate(200000, 6, 30, 50000);

        $this->assertSame(50000.0, $result['balloon_payment']);
        $this->assertEqualsWithDelta(50000.0, $result['schedule'][359]['balloon_payment'], 0.01);
        $this->assertEqualsWithDelta(0.0, $result['schedule'][359]['balance'], 0.01);
        $this->assertGreaterThan(0, $result['monthly_payment']);
    }

    #[Test]
    public function it_caps_a_balloon_payment_that_exceeds_the_principal(): void
    {
        $service = new MortgageCalculatorService;

        $result = $service->calculate(100000, 0, 1, 150000);

        $this->assertSame(100000.0, $result['balloon_payment']);
        $this->assertSame(0.0, $result['monthly_payment']);
        $this->assertSame(100000.0, $result['schedule'][11]['balloon_payment']);
        $this->assertSame(0.0, $result['schedule'][11]['balance']);
    }
}
