<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Services\SupplierService;
use Illuminate\Http\JsonResponse;

class SupplierController extends BaseApiController
{
    public function __construct(
        private SupplierService $service
    ) { }

    public function index(): JsonResponse
    {
        try {
            return $this->responseOk([
                'suppliers' => $this->service->listSuppliers(),
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível carregar os fornecedores.');
        }
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        try {
            $supplier = $this->service->createSupplier(
                trim($request->input('name')),
                trim((string) $request->input('document')) ?: null
            );

            return $this->responseCreated([
                'supplier' => $supplier,
            ], 'Fornecedor cadastrado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível cadastrar o fornecedor.');
        }
    }

    public function update(int $id, UpdateSupplierRequest $request): JsonResponse
    {
        try {
            $supplier = $this->service->updateSupplier($id, $request->only(['name', 'document']));

            return $this->responseOk([
                'supplier' => $supplier,
            ], 'Fornecedor atualizado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível atualizar o fornecedor.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->deleteSupplier($id);

            return $this->responseOk([], 'Fornecedor removido com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível remover o fornecedor.');
        }
    }
}
