<?php

namespace Tests\Unit;

use App\Models\Screening;
use PHPUnit\Framework\TestCase;

class ScreeningPriceTest extends TestCase
{
    public function test_premium_seat_costs_twenty_percent_more(): void
    {
        $screening = new Screening(['price' => 10]);

        $this->assertSame(10.0, $screening->priceFor('standard'));
        $this->assertSame(12.0, $screening->priceFor('premium'));
    }

    public function test_premium_price_is_rounded_to_cents(): void
    {
        $screening = new Screening(['price' => 8.55]);

        $this->assertSame(10.26, $screening->premiumPrice());
    }
}
