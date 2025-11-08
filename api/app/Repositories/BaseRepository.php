<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseRepository
{
    public function __construct(
        protected Model $model
    ) {}

    abstract protected function toArray(Model $model): array;

    public function find(int $id): ?array
    {
        $model = $this->model->newQuery()->find($id);

        return $model ? $this->toArray($model) : null;
    }

    public function listAll(string $orderBy = 'id', string $direction = 'asc'): Collection
    {
        return $this->model->newQuery()
            ->orderBy($orderBy, $direction)
            ->get()
            ->map(fn (Model $model) => $this->toArray($model));
    }

    public function create(array $attributes): array
    {
        $model = $this->model->newQuery()->create($attributes);

        return $this->toArray($model);
    }

    public function update(int $id, array $attributes): array
    {
        $model = $this->model->newQuery()->findOrFail($id);
        $model->fill($attributes)->save();

        return $this->toArray($model->refresh());
    }

    public function delete(int $id): void
    {
        $this->model->newQuery()->whereKey($id)->delete();
    }
}
