<?php

namespace App\Repositories;

use App\Models\Purchase;
use App\Models\PurchaseItem;

class PurchaseRepository
{
    public function __construct(
        private Purchase $purchase,
        private PurchaseItem $purchaseItem
    ) { }

    public function createPurchase(int $supplierId, float $total): array
    {
        $purchase = $this->purchase->newQuery()->create([
            'supplier_id' => $supplierId,
            'total_amount' => $total,
        ]);

        return $this->toArray($purchase->load('supplier'));
    }

    public function attachItem(
        int $purchaseId,
        int $productId,
        int $quantity,
        float $unitCost,
        float $subtotal
    ): array {
        $item = $this->purchaseItem->newQuery()->create([
            'purchase_id' => $purchaseId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'subtotal' => $subtotal,
        ]);

        return [
            'id' => $item->id,
            'product_id' => $productId,
            'quantity' => $item->quantity,
            'unit_cost' => (float) $item->unit_cost,
            'subtotal' => (float) $item->subtotal,
        ];
    }

    public function findWithItems(int $purchaseId): ?array
    {
        $purchase = $this->purchase->newQuery()
            ->with([
                'supplier',
                'items' => fn ($query) => $query->orderBy('id'),
                'items.product',
            ])
            ->find($purchaseId);

        if (! $purchase) {
            return null;
        }

        return $this->toArray($purchase, includeItems: true);
    }

    public function deleteItemsByPurchase(int $purchaseId): void
    {
        $this->purchaseItem->newQuery()->where('purchase_id', $purchaseId)->delete();
    }

    public function updatePurchase(int $purchaseId, int $supplierId, float $total): array
    {
        $purchase = $this->purchase->newQuery()->findOrFail($purchaseId);

        $purchase->fill([
            'supplier_id' => $supplierId,
            'total_amount' => $total,
        ])->save();

        return $this->toArray($purchase->load('supplier'));
    }

    public function deletePurchase(int $purchaseId): void
    {
        $this->purchase->newQuery()->whereKey($purchaseId)->delete();
    }

    public function listWithItems(array $filters = []): array
    {
        $query = $this->purchase->newQuery()
            ->with([
                'supplier',
                'items' => fn ($builder) => $builder->orderBy('id'),
                'items.product',
            ]);

        if (! empty($filters['supplier'])) {
            $query->whereHas('supplier', function ($builder) use ($filters) {
                $builder->where('name', 'like', '%'.$filters['supplier'].'%');
            });
        }

        if (! empty($filters['date_start'])) {
            $query->whereDate('created_at', '>=', $filters['date_start']);
        }

        if (! empty($filters['date_end'])) {
            $query->whereDate('created_at', '<=', $filters['date_end']);
        }

        return $query->orderByDesc('id')
            ->get()
            ->map(fn (Purchase $purchase) => $this->toArray($purchase, includeItems: true))
            ->all();
    }

    private function toArray(Purchase $purchase, bool $includeItems = false): array
    {
        $payload = [
            'id' => $purchase->id,
            'supplier' => $purchase->supplier?->name,
            'supplier_id' => $purchase->supplier_id,
            'total_amount' => (float) $purchase->total_amount,
            'created_at' => $purchase->created_at?->toIso8601String(),
        ];

        if ($includeItems) {
            $payload['items'] = $purchase->items->map(function (PurchaseItem $item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product' => $item->product?->name,
                    'quantity' => $item->quantity,
                    'unit_cost' => (float) $item->unit_cost,
                    'subtotal' => (float) $item->subtotal,
                ];
            })->all();
        }

        return $payload;
    }
}
