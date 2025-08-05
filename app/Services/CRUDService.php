<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class CRUDService
{
    public Model $model;
    public function find(int $id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function getList(): LengthAwarePaginator
    {
        return $this->model->paginate(15);
    }

    public function update(int $id, array $attributes): bool
    {
        return $this->model->where('id', $id)->update($attributes);
    }

    public function delete(int $id): bool {
        return $this->model->query()->delete($id);
    }

    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }
}
