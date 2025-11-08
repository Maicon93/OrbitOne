<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\PurchaseService;
use App\Services\SaleService;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::query()->get();
        $customers = Customer::query()->get();
        $suppliers = Supplier::query()->get();

        if ($products->isEmpty() || $customers->isEmpty() || $suppliers->isEmpty()) {
            return;
        }

        $saleService = app(SaleService::class);
        $purchaseService = app(PurchaseService::class);

        // Garantir estoque inicial confortável
        foreach ($products as $product) {
            if ($product->stock_quantity < 100) {
                $purchaseService->registerPurchase($suppliers->random()->id, [
                    [
                        'product_id' => $product->id,
                        'quantity' => 150,
                        'unit_cost' => max(50, $product->sale_price * 0.6),
                    ],
                ]);
            }
        }

        for ($i = 0; $i < 20; $i++) {
            $customer = $customers->random();
            $itemsCount = rand(1, min(3, $products->count()));
            $items = $products->random($itemsCount)->map(function (Product $product) use ($suppliers, $purchaseService) {
                $quantity = rand(1, 5);

                // Se faltar estoque para o item específico, reabastece rapidamente
                if ($product->stock_quantity < $quantity) {
                    $purchaseService->registerPurchase($suppliers->random()->id, [
                        [
                            'product_id' => $product->id,
                            'quantity' => 50,
                            'unit_cost' => max(50, $product->sale_price * 0.6),
                        ],
                    ]);

                    $product->refresh();
                }

                return [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->sale_price,
                ];
            })->all();

            $saleService->registerSale($customer->id, $items);
        }
    }
}
