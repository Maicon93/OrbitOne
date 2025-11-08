<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Services\PurchaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseController extends BaseApiController
{
    public function __construct(
        private PurchaseService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $purchases = $this->service->listPurchases([
                'supplier' => $request->query('supplier'),
                'date_start' => $request->query('date_start'),
                'date_end' => $request->query('date_end'),
            ]);

            return $this->responseOk([
                'purchases' => $purchases,
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível carregar as compras.');
        }
    }

    public function store(StorePurchaseRequest $request): JsonResponse
    {
        try {
            $payload = $this->service->registerPurchase(
                (int) $request->input('supplier_id'),
                $this->mapItems($request)
            );

            return $this->responseCreated([
                'purchase' => $payload,
            ], 'Compra registrada com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível registrar a compra.');
        }
    }

    public function update(StorePurchaseRequest $request, int $id): JsonResponse
    {
        try {
            $payload = $this->service->updatePurchase(
                $id,
                (int) $request->input('supplier_id'),
                $this->mapItems($request)
            );

            return $this->responseOk([
                'purchase' => $payload,
            ], 'Compra atualizada com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível atualizar a compra.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->deletePurchase($id);

            return $this->responseOk([], 'Compra removida com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível remover a compra.');
        }
    }

    private function mapItems(StorePurchaseRequest $request): array
    {
        return collect($request->input('items'))->map(function (array $item) {
            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'unit_cost' => (float) $item['unit_cost'],
            ];
        })->all();
    }
}
