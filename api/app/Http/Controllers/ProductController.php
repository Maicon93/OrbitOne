<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseApiController
{
    public function __construct(
        private ProductService $service
    ) {}

    public function index(): JsonResponse
    {
        try {
            return $this->responseOk([
                'products' => $this->service->listProducts(),
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível carregar os produtos.');
        }
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            $product = $this->service->createProduct(
                trim($request->input('name')),
                (float) $request->input('sale_price')
            );

            return $this->responseCreated([
                'product' => $product,
            ], 'Produto cadastrado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível cadastrar o produto.');
        }
    }

    public function update(int $id, UpdateProductRequest $request): JsonResponse
    {
        try {
            $product = $this->service->updateProduct(
                $id,
                $request->only(['name', 'sale_price'])
            );

            return $this->responseOk([
                'product' => $product,
            ], 'Produto atualizado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível atualizar o produto.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->deleteProduct($id);

            return $this->responseOk([], 'Produto removido com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível remover o produto.');
        }
    }

    public function report(Request $request): JsonResponse
    {
        try {
            return $this->responseOk([
                'products' => $this->service->getProductReport([
                    'product' => $request->query('product'),
                    'date_start' => $request->query('date_start'),
                    'date_end' => $request->query('date_end'),
                ]),
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível gerar o relatório de produtos.');
        }
    }
}
