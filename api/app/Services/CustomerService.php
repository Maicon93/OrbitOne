<?php

namespace App\Services;

use App\Repositories\CustomerRepository;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CustomerService
{
    public function __construct(
        private CustomerRepository $repository
    ) { }

    public function listCustomers(): array
    {
        return $this->repository->listAll(orderBy: 'name')->all();
    }

    public function createCustomer(string $name, string $document): array
    {
        $customer = $this->repository->create([
            'name' => $name,
            'document' => $document,
        ]);

        Log::info('Customer created', [
            'customer_id' => $customer['id'],
            'name' => $customer['name'],
            'document' => $customer['document'],
        ]);

        return $customer;
    }

    public function updateCustomer(int $customerId, array $attributes): array
    {
        $payload = [];

        if (array_key_exists('name', $attributes)) {
            $payload['name'] = trim((string) $attributes['name']);
        }

        if (array_key_exists('document', $attributes)) {
            $payload['document'] = trim((string) $attributes['document']);
        }

        if (empty($payload)) {
            throw new RuntimeException('Nenhuma informação para atualizar.');
        }

        $customer = $this->repository->update($customerId, $payload);

        Log::info('Customer updated', [
            'customer_id' => $customer['id'],
            'updated_fields' => array_keys($payload),
        ]);

        return $customer;
    }

    public function deleteCustomer(int $customerId): void
    {
        $customer = $this->repository->find($customerId);

        $this->repository->delete($customerId);

        Log::info('Customer deleted', [
            'customer_id' => $customerId,
            'name' => $customer['name'] ?? 'N/A',
        ]);
    }
}
