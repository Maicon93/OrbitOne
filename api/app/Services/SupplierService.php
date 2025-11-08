<?php

namespace App\Services;

use App\Repositories\SupplierRepository;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SupplierService
{
    public function __construct(
        private SupplierRepository $repository
    ) { }

    public function listSuppliers(): array
    {
        return $this->repository->listAll(orderBy: 'name')->all();
    }

    public function createSupplier(string $name, ?string $document = null): array
    {
        $supplier = $this->repository->create([
            'name' => $name,
            'document' => $document,
        ]);

        Log::info('Supplier created', [
            'supplier_id' => $supplier['id'],
            'name' => $supplier['name'],
            'document' => $supplier['document'],
        ]);

        return $supplier;
    }

    public function updateSupplier(int $supplierId, array $attributes): array
    {
        $payload = [];

        if (array_key_exists('name', $attributes)) {
            $payload['name'] = trim((string) $attributes['name']);
        }

        if (array_key_exists('document', $attributes)) {
            $payload['document'] = trim((string) $attributes['document']) ?: null;
        }

        if (empty($payload)) {
            throw new RuntimeException('Nenhuma informação para atualizar.');
        }

        $supplier = $this->repository->update($supplierId, $payload);

        Log::info('Supplier updated', [
            'supplier_id' => $supplier['id'],
            'updated_fields' => array_keys($payload),
        ]);

        return $supplier;
    }

    public function deleteSupplier(int $supplierId): void
    {
        $supplier = $this->repository->find($supplierId);

        $this->repository->delete($supplierId);

        Log::info('Supplier deleted', [
            'supplier_id' => $supplierId,
            'name' => $supplier['name'] ?? 'N/A',
        ]);
    }
}
