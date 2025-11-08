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
        Schema::table('purchases', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->after('id');
        });

        $this->migrateSupplierNamesToRelation();

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('supplier');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable(false)->change();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->string('supplier')->nullable()->after('supplier_id');
        });

        DB::table('purchases')
            ->orderBy('id')
            ->select('id', 'supplier_id')
            ->chunkById(100, function ($rows) {
                foreach ($rows as $row) {
                    $name = DB::table('suppliers')->where('id', $row->supplier_id)->value('name');
                    DB::table('purchases')->where('id', $row->id)->update([
                        'supplier' => $name,
                    ]);
                }
            });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('supplier_id');
            $table->string('supplier')->nullable(false)->change();
        });
    }

    private function migrateSupplierNamesToRelation(): void
    {
        $supplierMap = DB::table('suppliers')
            ->select('id', 'name')
            ->get()
            ->mapWithKeys(fn ($supplier) => [Str::lower($supplier->name) => $supplier->id]);

        DB::table('purchases')
            ->orderBy('id')
            ->select('id', 'supplier')
            ->chunkById(100, function ($purchases) use (&$supplierMap) {
                foreach ($purchases as $purchase) {
                    $supplierName = (string) $purchase->supplier;
                    $normalized = Str::lower($supplierName);
                    $supplierId = $supplierMap[$normalized] ?? null;

                    if (! $supplierId) {
                        $supplierId = DB::table('suppliers')->insertGetId([
                            'name' => $supplierName ?: 'Fornecedor desconhecido',
                            'document' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $supplierMap[$normalized] = $supplierId;
                    }

                    DB::table('purchases')->where('id', $purchase->id)->update([
                        'supplier_id' => $supplierId,
                    ]);
                }
            });
    }
};
