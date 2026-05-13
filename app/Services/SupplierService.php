<?php

namespace App\Services;

use App\Interfaces\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierService
{
    public function __construct(private SupplierRepositoryInterface $repository)
    {
    }

    public function getAllSuppliers(): LengthAwarePaginator
    {
        return $this->repository->all();
    }

    public function searchSuppliers(string $query): LengthAwarePaginator
    {
        return $this->repository->search($query);
    }

    public function getSupplier(int $id): ?Supplier
    {
        return $this->repository->find($id);
    }

    public function createSupplier(array $data): Supplier
    {
        return $this->repository->create($data);
    }

    public function updateSupplier(Supplier $supplier, array $data): Supplier
    {
        return $this->repository->update($supplier, $data);
    }

    public function deleteSupplier(Supplier $supplier): bool
    {
        return $this->repository->delete($supplier);
    }
}
