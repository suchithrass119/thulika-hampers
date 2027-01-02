<?php

namespace Tests\Feature;

use Symfony\Component\Process\Process;
use Tests\TestCase;

class ConcurrentStockTest extends TestCase
{
    public function test_concurrent_stock_adjustments_keep_a_consistent_ledger(): void
    {
        $process = new Process(
            [PHP_BINARY, base_path('scripts/test-concurrent-stock.php')],
            base_path(),
            [
                'APP_ENV' => 'testing',
                'DB_DATABASE' => 'thulika_test',
                'DB_USERNAME' => 'thulika_test',
            ],
        );
        $process->setTimeout(30);
        $process->run();

        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput().$process->getOutput());
        $result = json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertTrue($result['consistent']);
        $this->assertSame(2, $result['movement_count']);
        $this->assertContains($result['final_stock'], [4, 6]);
    }
}
