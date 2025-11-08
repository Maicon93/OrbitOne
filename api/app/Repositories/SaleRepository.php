<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\SaleItem;

class SaleRepository
{
    private Sale $sale;
    private SaleItem $saleItem;

    public function __construct(Sale $sale, SaleItem $saleItem)
    {
        $this->sale = $sale;
        $this->saleItem = $saleItem;
    }

    public function createSale(int $customerId, float $totalAmount, float $totalCost, float $totalProfit): array
    {
        $sale = $this->sale->newQuery()->create([
            'customer_id' => $customerId,
            'total_amount' => $totalAmount,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
        ]);

        return $this->toArray($sale->load('customer'));
    }

    public function attachItem(
        int $saleId,
        int $productId,
        int $quantity,
        float $unitPrice,
        float $unitCost,
        float $subtotal,
        float $profit
    ): array {
        $item = $this->saleItem->newQuery()->create([
            'sale_id' => $saleId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'unit_cost' => $unitCost,
            'subtotal' => $subtotal,
            'profit' => $profit,
        ]);

        return [
            'id' => $item->id,
            'product_id' => $productId,
            'quantity' => $item->quantity,
            'unit_price' => (float) $item->unit_price,
            'unit_cost' => (float) $item->unit_cost,
            'subtotal' => (float) $item->subtotal,
            'profit' => (float) $item->profit,
        ];
    }

    public function deleteItemsBySale(int $saleId): void
    {
        $this->saleItem->newQuery()->where('sale_id', $saleId)->delete();
    }

    public function updateSale(int $saleId, int $customerId, float $totalAmount, float $totalCost, float $totalProfit): array
    {
        $sale = $this->sale->newQuery()->findOrFail($saleId);

        $sale->fill([
            'customer_id' => $customerId,
            'total_amount' => $totalAmount,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
        ])->save();

        return $this->toArray($sale->load('customer'));
    }

    public function findWithItems(int $saleId): ?array
    {
        $sale = $this->sale->newQuery()
            ->with(['customer', 'items' => fn ($query) => $query->orderBy('id'), 'items.product'])
            ->find($saleId);

        if (! $sale) {
            return null;
        }

        return $this->toArray($sale, includeItems: true);
    }

    public function listWithItems(array $filters = []): array
    {
        $query = $this->sale->newQuery()
            ->with(['customer', 'items' => fn ($builder) => $builder->orderBy('id'), 'items.product']);

        if (! empty($filters['customer'])) {
            $query->whereHas('customer', function ($builder) use ($filters) {
                $builder->where('name', 'like', '%'.$filters['customer'].'%');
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
            ->map(fn (Sale $sale) => $this->toArray($sale, includeItems: true))
            ->all();
    }

    public function deleteSale(int $saleId): void
    {
        $this->sale->newQuery()->whereKey($saleId)->delete();
    }

    private function toArray(Sale $sale, bool $includeItems = false): array
    {
        $payload = [
            'id' => $sale->id,
            'customer' => $sale->customer?->name,
            'customer_id' => $sale->customer_id,
            'total_amount' => (float) $sale->total_amount,
            'total_cost' => (float) $sale->total_cost,
            'total_profit' => (float) $sale->total_profit,
            'created_at' => $sale->created_at?->toIso8601String(),
        ];

        if ($includeItems) {
            $payload['items'] = $sale->items->map(function (SaleItem $item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product' => $item->product?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'unit_cost' => (float) $item->unit_cost,
                    'subtotal' => (float) $item->subtotal,
                    'profit' => (float) $item->profit,
                ];
            })->all();
        }

        return $payload;
    }
}
