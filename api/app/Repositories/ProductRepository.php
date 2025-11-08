<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    protected function toArray(Model $model): array
    {
        /** @var Product $model */
        return [
            'id' => $model->id,
            'name' => $model->name,
            'average_cost' => (float) $model->average_cost,
            'sale_price' => (float) $model->sale_price,
            'stock_quantity' => $model->stock_quantity,
        ];
    }

    public function findOne(int $productId): array
    {
        $product = $this->model->newQuery()->findOrFail($productId);

        return $this->toArray($product);
    }

    public function hasPurchaseRecords(int $productId): bool
    {
        return PurchaseItem::query()->where('product_id', $productId)->exists();
    }

    public function hasSaleRecords(int $productId): bool
    {
        return SaleItem::query()->where('product_id', $productId)->exists();
    }

    public function increaseStockAndRecalculateCost(int $productId, int $quantity, float $unitCost): void
    {
        $product = $this->model->newQuery()->lockForUpdate()->find($productId);

        if (! $product) {
            return;
        }

        $currentStock = $product->stock_quantity;
        $currentCost = $product->average_cost;

        $newStock = $currentStock + $quantity;
        $totalCurrentValue = $currentStock * $currentCost;
        $totalNewValue = $quantity * $unitCost;
        $newCost = $newStock > 0 ? ($totalCurrentValue + $totalNewValue) / $newStock : 0;

        $product->fill([
            'stock_quantity' => $newStock,
            'average_cost' => $newCost,
        ])->save();
    }

    public function decreaseStock(int $productId, int $quantity): void
    {
        $product = $this->model->newQuery()->lockForUpdate()->find($productId);

        if (! $product) {
            return;
        }

        if ($product->stock_quantity < $quantity) {
            throw new RuntimeException('Estoque insuficiente para concluir a operação.');
        }

        $product->fill([
            'stock_quantity' => $product->stock_quantity - $quantity,
        ])->save();
    }

    public function restoreStock(int $productId, int $quantity): void
    {
        $product = $this->model->newQuery()->lockForUpdate()->find($productId);

        if (! $product) {
            return;
        }

        $product->fill([
            'stock_quantity' => $product->stock_quantity + $quantity,
        ])->save();
    }

    public function revertPurchaseImpact(int $productId, int $quantity, float $unitCost): void
    {
        $product = $this->model->newQuery()->lockForUpdate()->find($productId);

        if (! $product) {
            return;
        }

        if ($product->stock_quantity < $quantity) {
            throw new RuntimeException('Não há estoque suficiente para remover esta compra.');
        }

        $currentStock = $product->stock_quantity;
        $currentCost = $product->average_cost;

        $newStock = $currentStock - $quantity;
        $currentValue = $currentStock * $currentCost;
        $removedValue = $quantity * $unitCost;
        $newValue = max($currentValue - $removedValue, 0);
        $newAverageCost = $newStock > 0 ? $newValue / $newStock : 0;

        $product->fill([
            'stock_quantity' => $newStock,
            'average_cost' => $newAverageCost,
        ])->save();
    }

    public function getProductSalesStats(int $productId, ?string $dateStart = null, ?string $dateEnd = null): array
    {
        $query = SaleItem::query()
            ->where('product_id', $productId);

        // Filtrar por data se fornecido
        if ($dateStart || $dateEnd) {
            $query->whereHas('sale', function ($q) use ($dateStart, $dateEnd) {
                if ($dateStart) {
                    $q->where('created_at', '>=', $dateStart . ' 00:00:00');
                }
                if ($dateEnd) {
                    $q->where('created_at', '<=', $dateEnd . ' 23:59:59');
                }
            });
        }

        $stats = $query->selectRaw('
                SUM(quantity) as quantity_sold,
                SUM(subtotal) as total_revenue,
                SUM(unit_cost * quantity) as total_cost,
                SUM(profit) as total_profit
            ')
            ->first();

        return [
            'quantity_sold' => (int) ($stats->quantity_sold ?? 0),
            'total_revenue' => (float) ($stats->total_revenue ?? 0),
            'total_cost' => (float) ($stats->total_cost ?? 0),
            'total_profit' => (float) ($stats->total_profit ?? 0),
        ];
    }
}
