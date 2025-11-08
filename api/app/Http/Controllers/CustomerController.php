<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;

class CustomerController extends BaseApiController
{
    public function __construct(
        private CustomerService $service
    ) { }

    public function index(): JsonResponse
    {
        try {
            return $this->responseOk([
                'customers' => $this->service->listCustomers(),
            ]);
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível carregar os clientes.');
        }
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        try {
            $customer = $this->service->createCustomer(
                trim($request->input('name')),
                trim($request->input('document'))
            );

            return $this->responseCreated([
                'customer' => $customer,
            ], 'Cliente cadastrado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível cadastrar o cliente.');
        }
    }

    public function update(int $id, UpdateCustomerRequest $request): JsonResponse
    {
        try {
            $customer = $this->service->updateCustomer($id, $request->only(['name', 'document']));

            return $this->responseOk([
                'customer' => $customer,
            ], 'Cliente atualizado com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível atualizar o cliente.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->deleteCustomer($id);

            return $this->responseOk([], 'Cliente removido com sucesso!');
        } catch (\Exception $e) {
            return $this->responseError('Não foi possível remover o cliente.');
        }
    }
}
