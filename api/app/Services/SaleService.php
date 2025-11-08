<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\SaleRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SaleService
{
    public function __construct(
        private SaleRepository $sales,
        private ProductRepository $products,
    ) {}

    public function listSales(array $filters = []): array
    {
        return $this->sales->listWithItems($filters);
    }

    public function registerSale(int $customerId, array $items): array
    {
        return DB::transaction(function () use ($customerId, $items) {
            $normalizedItems = $this->normalizeItems($items);
            $totals = $this->summarizeSale($normalizedItems);

            $sale = $this->sales->createSale(
                $customerId,
                $totals['amount'],
                $totals['cost'],
                $totals['profit']
            );

            $itemsPayload = $this->persistSaleItems($sale['id'], $normalizedItems);

            $payload = [
                'id' => $sale['id'],
                'customer' => $sale['customer'],
                'customer_id' => $sale['customer_id'],
                'total_amount' => $sale['total_amount'],
                'total_cost' => $sale['total_cost'],
                'total_profit' => $sale['total_profit'],
                'created_at' => $sale['created_at'],
                'items' => $itemsPayload,
            ];

            Log::info('Sale created', [
                'sale_id' => $payload['id'],
                'customer_id' => $payload['customer_id'],
                'total' => $payload['total_amount'],
                'profit' => $payload['total_profit'],
            ]);

            return $payload;
        });
    }

    public function cancelSale(int $saleId): array
    {
        return DB::transaction(function () use ($saleId) {
            $sale = $this->sales->findWithItems($saleId);

            if (! $sale) {
                throw new RuntimeException('Venda não encontrada.');
            }

            foreach ($sale['items'] as $item) {
                $this->products->restoreStock($item['product_id'], $item['quantity']);
            }

            $this->sales->deleteItemsBySale($saleId);
            $this->sales->deleteSale($saleId);

            $payload = [
                'id' => $sale['id'],
                'customer' => $sale['customer'],
                'customer_id' => $sale['customer_id'],
                'total_amount' => $sale['total_amount'],
                'total_cost' => $sale['total_cost'],
                'total_profit' => $sale['total_profit'],
                'created_at' => $sale['created_at'],
                'items' => array_map(function (array $item) {
                    return [
                        'id' => $item['id'],
                        'product' => $item['product'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'unit_cost' => $item['unit_cost'],
                        'subtotal' => $item['subtotal'],
                        'profit' => $item['profit'],
                        'product_id' => $item['product_id'],
                    ];
                }, $sale['items']),
            ];

            Log::info('Sale cancelled', [
                'sale_id' => $payload['id'],
                'customer_id' => $payload['customer_id'],
            ]);

            return $payload;
        });
    }

    public function updateSale(int $saleId, int $customerId, array $items): array
    {
        return DB::transaction(function () use ($saleId, $customerId, $items) {
            $sale = $this->sales->findWithItems($saleId);

            if (! $sale) {
                throw new RuntimeException('Venda não encontrada.');
            }

            foreach ($sale['items'] as $item) {
                $this->products->restoreStock($item['product_id'], $item['quantity']);
            }

            $this->sales->deleteItemsBySale($saleId);

            $normalizedItems = $this->normalizeItems($items);
            $totals = $this->summarizeSale($normalizedItems);

            $updatedSale = $this->sales->updateSale(
                $saleId,
                $customerId,
                $totals['amount'],
                $totals['cost'],
                $totals['profit']
            );

            $itemsPayload = $this->persistSaleItems($saleId, $normalizedItems);

            $payload = [
                'id' => $updatedSale['id'],
                'customer' => $updatedSale['customer'],
                'customer_id' => $updatedSale['customer_id'],
                'total_amount' => $updatedSale['total_amount'],
                'total_cost' => $updatedSale['total_cost'],
                'total_profit' => $updatedSale['total_profit'],
                'created_at' => $updatedSale['created_at'],
                'items' => $itemsPayload,
            ];

            Log::info('Sale updated', [
                'sale_id' => $payload['id'],
                'customer_id' => $payload['customer_id'],
                'total' => $payload['total_amount'],
                'profit' => $payload['total_profit'],
            ]);

            return $payload;
        });
    }

    private function normalizeItems(array $items)
    {
        return collect($items)->map(function (array $item) {
            $product = $this->products->find((int) $item['product_id']);

            if (! $product) {
                throw new RuntimeException('Produto não encontrado.');
            }

            if ($product['stock_quantity'] < $item['quantity']) {
                throw new RuntimeException('Estoque insuficiente para o produto '.$product['name'].'.');
            }

            $subtotal = $item['quantity'] * $item['unit_price'];
            $costTotal = $item['quantity'] * $product['average_cost'];

            return [
                'product_id' => $product['id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'unit_cost' => $product['average_cost'],
                'subtotal' => $subtotal,
                'cost' => $costTotal,
                'profit' => $subtotal - $costTotal,
                'product' => $product,
            ];
        });
    }

    private function summarizeSale($items): array
    {
        return [
            'amount' => $items->sum('subtotal'),
            'cost' => $items->sum('cost'),
            'profit' => $items->sum('profit'),
        ];
    }

    private function persistSaleItems(int $saleId, $items)
    {
        return $items->map(function (array $item) use ($saleId) {
            $record = $this->sales->attachItem(
                $saleId,
                $item['product_id'],
                $item['quantity'],
                $item['unit_price'],
                $item['unit_cost'],
                $item['subtotal'],
                $item['profit']
            );

            $this->products->decreaseStock($item['product_id'], $item['quantity']);

            return [
                'id' => $record['id'],
                'product' => $item['product']['name'] ?? null,
                'quantity' => $record['quantity'],
                'unit_price' => $record['unit_price'],
                'unit_cost' => $record['unit_cost'],
                'subtotal' => $record['subtotal'],
                'profit' => $record['profit'],
                'product_id' => $record['product_id'],
            ];
        })->all();
    }
}
