<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::query()->firstOrCreate(
            ['document' => '000.000.000-00'],
            [
                'name' => 'Consumidor Final',
            ]
        );
    }
}
