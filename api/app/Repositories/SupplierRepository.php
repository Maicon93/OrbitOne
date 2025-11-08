<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;

class SupplierRepository extends BaseRepository
{
    public function __construct(Supplier $model)
    {
        parent::__construct($model);
    }

    protected function toArray(Model $model): array
    {
        /** @var Supplier $model */
        return [
            'id' => $model->id,
            'name' => $model->name,
            'document' => $model->document,
        ];
    }
}
