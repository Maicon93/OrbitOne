<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function __construct(
        private ProductRepository $repository
    ) {}

    public function listProducts(): array
    {
        return $this->repository->listAll(orderBy: 'name')->all();
    }

    public function createProduct(string $name, float $salePrice): array
    {
        $product = $this->repository->create([
            'name' => $name,
            'sale_price' => $salePrice,
            'average_cost' => 0,
            'stock_quantity' => 0,
        ]);

        Log::info('Product created', [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'sale_price' => $product['sale_price'],
        ]);

        return $product;
    }

    public function updateProduct(int $productId, array $attributes): array
    {
        $payload = [];

        if (array_key_exists('name', $attributes)) {
            $payload['name'] = trim((string) $attributes['name']);
        }

        if (array_key_exists('sale_price', $attributes)) {
            $payload['sale_price'] = (float) $attributes['sale_price'];
        }

        $product = $this->repository->update($productId, $payload);

        Log::info('Product updated', [
            'product_id' => $product['id'],
            'updated_fields' => array_keys($payload),
        ]);

        return $product;
    }

    public function deleteProduct(int $productId): void
    {
        $product = $this->repository->findOne($productId);

        if (($product['stock_quantity'] ?? 0) > 0) {
            $this->throwDeletionError('Não é possível remover produtos com estoque disponível.');
        }

        if ($this->repository->hasPurchaseRecords($productId)) {
            $this->throwDeletionError('Não é possível remover produtos vinculados a compras.');
        }

        if ($this->repository->hasSaleRecords($productId)) {
            $this->throwDeletionError('Não é possível remover produtos vinculados a vendas.');
        }

        $this->repository->delete($productId);

        Log::info('Product deleted', [
            'product_id' => $productId,
            'name' => $product['name'],
        ]);
    }

    public function getProductReport(array $filters = []): array
    {
        $products = $this->repository->listAll(orderBy: 'name')->all();

        $report = [];

        foreach ($products as $product) {
            // Filtrar por nome do produto
            if (!empty($filters['product'])) {
                $searchTerm = mb_strtolower($filters['product']);
                $productName = mb_strtolower($product['name']);
                if (strpos($productName, $searchTerm) === false) {
                    continue;
                }
            }

            $salesData = $this->repository->getProductSalesStats(
                $product['id'],
                $filters['date_start'] ?? null,
                $filters['date_end'] ?? null
            );

            $report[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'salePrice' => $product['sale_price'],
                'averageCost' => $product['average_cost'],
                'stockQuantity' => $product['stock_quantity'],
                'quantitySold' => $salesData['quantity_sold'] ?? 0,
                'totalRevenue' => $salesData['total_revenue'] ?? 0,
                'totalCost' => $salesData['total_cost'] ?? 0,
                'totalProfit' => $salesData['total_profit'] ?? 0,
            ];
        }

        return $report;
    }

    protected function throwDeletionError(string $message): void
    {
        throw ValidationException::withMessages([
            'product' => $message,
        ]);
    }
}
