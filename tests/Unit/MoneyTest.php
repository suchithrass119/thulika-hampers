<?php

namespace Tests\Unit;

use App\Support\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_uses_indian_digit_grouping(): void
    {
        $this->assertSame('₹0', Money::format(0));
        $this->assertSame('₹950', Money::format(95000));
        $this->assertSame('₹3,450', Money::format(345000));
        $this->assertSame('₹1,23,456', Money::format(12345600));
        $this->assertSame('₹1,00,00,000.05', Money::format(1000000005));
    }

    public function test_it_refuses_negative_amounts(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::format(-1);
    }
}
