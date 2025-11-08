<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sale_price',
        'average_cost',
        'stock_quantity',
    ];

    protected $casts = [
        'sale_price' => 'decimal:2',
        'average_cost' => 'decimal:4',
        'stock_quantity' => 'integer',
    ];

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
