<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            ['name' => 'Magazine Luiza', 'document' => '47.960.950/0001-90'],
            ['name' => 'Gaming Go', 'document' => '12.345.678/0001-99'],
            ['name' => 'Brasil Atacadista', 'document' => '98.765.432/0001-11'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::query()->firstOrCreate(
                ['name' => $supplier['name']],
                ['document' => $supplier['document'] ?? null]
            );
        }
    }
}
