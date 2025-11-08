<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('id');
        });

        $this->migrateCustomers();

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('customer');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable(false)->change();
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->string('customer')->nullable()->after('customer_id');
        });

        DB::table('sales')
            ->orderBy('id')
            ->select('id', 'customer_id')
            ->chunkById(100, function ($rows) {
                foreach ($rows as $row) {
                    $name = DB::table('customers')->where('id', $row->customer_id)->value('name');
                    DB::table('sales')->where('id', $row->id)->update([
                        'customer' => $name,
                    ]);
                }
            });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->string('customer')->nullable(false)->change();
        });
    }

    private function migrateCustomers(): void
    {
        $customerMap = DB::table('customers')
            ->select('id', 'name')
            ->get()
            ->mapWithKeys(fn ($customer) => [Str::lower($customer->name) => $customer->id]);

        DB::table('sales')
            ->orderBy('id')
            ->select('id', 'customer')
            ->chunkById(100, function ($sales) use (&$customerMap) {
                foreach ($sales as $sale) {
                    $customerName = (string) $sale->customer;
                    $normalized = Str::lower($customerName);
                    $customerId = $customerMap[$normalized] ?? null;

                    if (! $customerId) {
                        $customerId = DB::table('customers')->insertGetId([
                            'name' => $customerName ?: 'Cliente desconhecido',
                            'document' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $customerMap[$normalized] = $customerId;
                    }

                    DB::table('sales')->where('id', $sale->id)->update([
                        'customer_id' => $customerId,
                    ]);
                }
            });
    }
};
