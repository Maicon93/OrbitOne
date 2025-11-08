<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class CustomerRepository extends BaseRepository
{
    public function __construct(Customer $model)
    {
        parent::__construct($model);
    }

    protected function toArray(Model $model): array
    {
        /** @var Customer $model */
        return [
            'id' => $model->id,
            'name' => $model->name,
            'document' => $model->document,
        ];
    }
}
