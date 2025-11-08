<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\PurchaseRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PurchaseService
{
    public function __construct(
        private PurchaseRepository $purchases,
        private ProductRepository $products,
    ) { }

    public function listPurchases(array $filters = []): array
    {
        return $this->purchases->listWithItems($filters);
    }

    public function registerPurchase(int $supplierId, array $items): array
    {
        return DB::transaction(function () use ($supplierId, $items) {
            $normalizedItems = $this->normalizeItems($items);
            $total = $normalizedItems->sum('subtotal');

            $purchase = $this->purchases->createPurchase($supplierId, $total);

            Log::info('Purchase created', [
                'purchase_id' => $purchase['id'],
                'supplier_id' => $purchase['supplier_id'],
                'total' => $purchase['total_amount'],
            ]);

            $itemsPayload = $normalizedItems->map(function (array $item) use ($purchase) {
                $record = $this->purchases->attachItem(
                    $purchase['id'],
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost'],
                    $item['subtotal']
                );

                $this->products->increaseStockAndRecalculateCost(
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost']
                );

                return [
                    'id' => $record['id'],
                    'product' => $item['product']['name'] ?? null,
                    'quantity' => $record['quantity'],
                    'unit_cost' => $record['unit_cost'],
                    'subtotal' => $record['subtotal'],
                    'product_id' => $record['product_id'],
                ];
            })->all();

            return [
                'id' => $purchase['id'],
                'supplier' => $purchase['supplier'],
                'supplier_id' => $purchase['supplier_id'],
                'total_amount' => $purchase['total_amount'],
                'created_at' => $purchase['created_at'],
                'items' => $itemsPayload,
            ];
        });
    }

    public function updatePurchase(int $purchaseId, int $supplierId, array $items): array
    {
        return DB::transaction(function () use ($purchaseId, $supplierId, $items) {
            $purchase = $this->purchases->findWithItems($purchaseId);

            if (! $purchase) {
                throw new RuntimeException('Compra não encontrada.');
            }

            foreach ($purchase['items'] as $item) {
                $this->products->revertPurchaseImpact(
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost']
                );
            }

            $this->purchases->deleteItemsByPurchase($purchaseId);

            $normalizedItems = $this->normalizeItems($items);
            $total = $normalizedItems->sum('subtotal');

            $updatedPurchase = $this->purchases->updatePurchase($purchaseId, $supplierId, $total);

            Log::info('Purchase updated', [
                'purchase_id' => $updatedPurchase['id'],
                'supplier_id' => $updatedPurchase['supplier_id'],
                'total' => $updatedPurchase['total_amount'],
            ]);

            $itemsPayload = $normalizedItems->map(function (array $item) use ($purchaseId) {
                $record = $this->purchases->attachItem(
                    $purchaseId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost'],
                    $item['subtotal']
                );

                $this->products->increaseStockAndRecalculateCost(
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost']
                );

                return [
                    'id' => $record['id'],
                    'product' => $item['product']['name'] ?? null,
                    'quantity' => $record['quantity'],
                    'unit_cost' => $record['unit_cost'],
                    'subtotal' => $record['subtotal'],
                    'product_id' => $record['product_id'],
                ];
            })->all();

            return [
                'id' => $updatedPurchase['id'],
                'supplier' => $updatedPurchase['supplier'],
                'supplier_id' => $updatedPurchase['supplier_id'],
                'total_amount' => $updatedPurchase['total_amount'],
                'created_at' => $updatedPurchase['created_at'],
                'items' => $itemsPayload,
            ];
        });
    }

    public function deletePurchase(int $purchaseId): void
    {
        DB::transaction(function () use ($purchaseId) {
            $purchase = $this->purchases->findWithItems($purchaseId);

            if (! $purchase) {
                throw new RuntimeException('Compra não encontrada.');
            }

            foreach ($purchase['items'] as $item) {
                $this->products->revertPurchaseImpact(
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_cost']
                );
            }

            $this->purchases->deleteItemsByPurchase($purchaseId);
            $this->purchases->deletePurchase($purchaseId);

            Log::info('Purchase deleted', [
                'purchase_id' => $purchaseId,
            ]);
        });
    }

    private function normalizeItems(array $items)
    {
        return collect($items)->map(function (array $item) {
            $product = $this->products->find((int) $item['product_id']);

            if (! $product) {
                throw new RuntimeException('Produto não encontrado.');
            }

            return [
                'product_id' => $product['id'],
                'quantity' => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
                'subtotal' => $item['quantity'] * $item['unit_cost'],
                'product' => $product,
            ];
        });
    }
}
