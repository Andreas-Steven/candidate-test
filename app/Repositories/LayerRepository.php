<?php

namespace App\Repositories;

use App\Interfaces\LayerRepositoryInterface;
use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Pagination\Paginator;

class LayerRepository implements LayerRepositoryInterface
{
    public function findByLayup(Layup $layup): Paginator
    {
        return $layup->layers()->orderBy('layer_order')->paginate(15);
    }

    public function find(int $id): ?Layer
    {
        return Layer::find($id);
    }

    public function create(array $data): Layer
    {
        return Layer::create($data);
    }

    public function update(Layer $layer, array $data): Layer
    {
        $layer->update($data);
        return $layer;
    }

    public function delete(Layer $layer): bool
    {
        return $layer->delete();
    }
}
