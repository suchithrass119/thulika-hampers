<?php

declare(strict_types=1);

/**
 * Concurrent stock adjustment regression. Uses the dedicated test database only.
 * Does not print credentials.
 */

use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Inventory\Models\StockMovement;
use App\Modules\Inventory\Services\InventoryService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$root = dirname(__DIR__);

require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! app()->environment('testing')) {
    fwrite(STDERR, "Concurrent stock testing runs only with APP_ENV=testing.\n");
    exit(1);
}

$database = (string) config('database.connections.'.config('database.default').'.database');
if ($database !== 'thulika_test') {
    fwrite(STDERR, "Concurrent stock testing refuses any database other than thulika_test.\n");
    exit(1);
}

if (! function_exists('pcntl_fork')) {
    fwrite(STDERR, "pcntl is required for the concurrent stock test.\n");
    exit(1);
}

$product = Product::query()->create([
    'name' => 'Concurrent stock hamper',
    'slug' => 'concurrent-stock-hamper-'.bin2hex(random_bytes(4)),
    'summary' => 'Disposable concurrent stock record',
    'description' => 'Used only by the concurrent stock regression.',
    'is_featured' => false,
    'is_customizable' => false,
    'sort_order' => 999,
]);
$product->status = 'draft';
$product->is_demo = true;
$product->save();

$variant = new ProductVariant;
$variant->product_id = $product->id;
$variant->sku = 'TH-CONC-'.strtoupper(bin2hex(random_bytes(3)));
$variant->price_paise = 10000;
$variant->stock_on_hand = 10;
$variant->made_to_order = false;
$variant->is_default = true;
$variant->is_active = true;
$variant->save();

$admin = User::factory()->administrator()->create();
$quantities = [4, 6];
$children = [];

foreach ($quantities as $quantity) {
    $pid = pcntl_fork();
    if ($pid === -1) {
        fwrite(STDERR, "Could not start a concurrent worker.\n");
        exit(1);
    }

    if ($pid === 0) {
        DB::purge();
        DB::reconnect();
        usleep(80000);
        app(InventoryService::class)->setStock($variant->fresh() ?? $variant, $quantity, $admin->fresh(), 'recount', 'Concurrent worker '.$quantity);
        exit(0);
    }

    $children[] = $pid;
}

foreach ($children as $pid) {
    pcntl_waitpid($pid, $status);
    if (! pcntl_wifexited($status) || pcntl_wexitstatus($status) !== 0) {
        fwrite(STDERR, "A concurrent stock worker failed.\n");
        exit(1);
    }
}

$variant->refresh();
$movements = StockMovement::query()
    ->where('product_variant_id', $variant->id)
    ->orderBy('id')
    ->get();

$ok = in_array($variant->stock_on_hand, $quantities, true)
    && $movements->count() === 2
    && (int) $movements->last()->balance_after === (int) $variant->stock_on_hand
    && (int) $movements[0]->balance_after + (int) $movements[1]->quantity_change === (int) $movements[1]->balance_after;

$result = [
    'final_stock' => $variant->stock_on_hand,
    'movement_count' => $movements->count(),
    'balances' => $movements->pluck('balance_after')->all(),
    'changes' => $movements->pluck('quantity_change')->all(),
    'consistent' => $ok,
];

$variant->stockMovements()->delete();
$variant->delete();
$product->delete();
$admin->delete();

echo json_encode($result, JSON_THROW_ON_ERROR)."\n";
exit($ok ? 0 : 1);
