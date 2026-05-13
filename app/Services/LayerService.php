<?php

namespace App\Services;

use App\Interfaces\LayerRepositoryInterface;
use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Pagination\Paginator;

class LayerService
{
    public function __construct(private LayerRepositoryInterface $repository)
    {
    }

    public function getLayersByLayup(Layup $layup): Paginator
    {
        return $this->repository->findByLayup($layup);
    }

    public function getLayer(int $id): ?Layer
    {
        return $this->repository->find($id);
    }

    public function createLayer(array $data): Layer
    {
        return $this->repository->create($data);
    }

    public function updateLayer(Layer $layer, array $data): Layer
    {
        return $this->repository->update($layer, $data);
    }

    public function deleteLayer(Layer $layer): bool
    {
        return $this->repository->delete($layer);
    }
}
