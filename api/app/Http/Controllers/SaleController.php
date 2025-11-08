<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleController extends BaseApiController
{
    public function __construct(
        private SaleService $service
    ) { }

    public function index(Request $request): JsonResponse
    {
        try {
            $sales = $this->service->listSales([
                'customer' => $request->query('customer'),
                'date_start' => $request->query('date_start'),
                'date_end' => $request->query('date_end'),
            ]);

            return $this->responseOk([
                'sales' => $sales,
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível carregar as vendas.');
        }
    }

    public function store(StoreSaleRequest $request): JsonResponse
    {
        try {
            $sale = $this->service->registerSale(
                (int) $request->input('customer_id'),
                $this->mapItems($request)
            );

            return $this->responseCreated([
                'sale' => $sale,
            ], 'Venda registrada com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível registrar a venda.');
        }
    }

    public function update(StoreSaleRequest $request, int $id): JsonResponse
    {
        try {
            $sale = $this->service->updateSale(
                $id,
                (int) $request->input('customer_id'),
                $this->mapItems($request)
            );

            return $this->responseOk([
                'sale' => $sale,
            ], 'Venda atualizada com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível atualizar a venda.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $sale = $this->service->cancelSale($id);

            return $this->responseOk([
                'sale' => $sale,
            ], 'Venda cancelada e estoque revertido com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível cancelar a venda.');
        }
    }

    private function mapItems(StoreSaleRequest $request): array
    {
        return collect($request->input('items'))->map(function (array $item) {
            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'unit_price' => (float) $item['unit_price'],
            ];
        })->all();
    }
}
