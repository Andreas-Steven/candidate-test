<?php

namespace App\Services;

use App\Interfaces\LayupRepositoryInterface;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Pagination\Paginator;

class LayupService
{
    public function __construct(private LayupRepositoryInterface $repository)
    {
    }

    public function getLayupsBySupplier(Supplier $supplier): Paginator
    {
        return $this->repository->findBySupplier($supplier);
    }

    public function getLayup(int $id): ?Layup
    {
        return $this->repository->find($id);
    }

    public function createLayup(array $data): Layup
    {
        return $this->repository->create($data);
    }

    public function updateLayup(Layup $layup, array $data): Layup
    {
        return $this->repository->update($layup, $data);
    }

    public function deleteLayup(Layup $layup): bool
    {
        return $this->repository->delete($layup);
    }
}
